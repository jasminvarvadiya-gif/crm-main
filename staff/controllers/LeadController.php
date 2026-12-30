<?php
declare(strict_types=1);

final class LeadController
{
    public static function index(): void
    {
        $user = Auth::requireAuth();
        $filters = [
            'search'    => Validator::cleanString($_GET['search'] ?? ''),
            'status'    => Validator::cleanString($_GET['status'] ?? ''),
            'priority'  => Validator::cleanString($_GET['priority'] ?? ''),
            'source_id' => Validator::cleanInt($_GET['source_id'] ?? null),
        ];

        Blade::render('user.leads.index', [
            'pageTitle' => 'Lead Management — ' . APP_NAME,
            'activeNav' => 'leads',
            'user'      => $user,
            'flash'     => Response::consumeFlash(),
            'leads'     => Lead::list($filters, $user),
            'sources'   => AdminSettings::leadSources(true),
            'filters'   => $filters,
        ]);
    }

    public static function create(): void
    {
        $user = Auth::requireAuth();
        Blade::render('user.leads.form', [
            'pageTitle'    => 'New Lead — ' . APP_NAME,
            'activeNav'    => 'leads',
            'user'         => $user,
            'flash'        => Response::consumeFlash(),
            'lead'         => null,
            'sources'      => AdminSettings::leadSources(true),
            'owners'       => RBAC::assignableUsers($user),
            'customFields' => CustomField::forEntity('lead'),
            'customValues' => [],
        ]);
    }

    public static function store(): void
    {
        $user = Auth::requireAuth();
        Csrf::verifyOrAbort();

        $fullName = Validator::cleanString($_POST['full_name'] ?? '', 140);
        if ($fullName === '') {
            Response::flash('error', 'Lead full name is required.');
            Response::redirect(route_url('leads/create'));
        }

        $ownerId = Validator::cleanInt($_POST['owner_id'] ?? null, (int)$user['id']);
        if (!RBAC::canAccessOwner($ownerId, $user)) {
            $ownerId = (int)$user['id'];
        }

        $leadId = Lead::create([
            'full_name'       => $fullName,
            'company_name'    => Validator::cleanString($_POST['company_name'] ?? '', 160),
            'email'           => Validator::cleanEmail($_POST['email'] ?? ''),
            'phone'           => Validator::cleanString($_POST['phone'] ?? '', 40),
            'job_title'       => Validator::cleanString($_POST['job_title'] ?? '', 100),
            'lead_source_id'  => Validator::cleanInt($_POST['lead_source_id'] ?? null),
            'status'          => Validator::inEnum($_POST['status'] ?? 'new', ['new', 'contacted', 'qualified', 'unqualified'], 'new'),
            'priority'        => Validator::inEnum($_POST['priority'] ?? 'medium', ['low', 'medium', 'high', 'urgent'], 'medium'),
            'estimated_value' => Validator::cleanFloat($_POST['estimated_value'] ?? 0),
            'owner_id'        => $ownerId,
            'notes'           => Validator::cleanText($_POST['notes'] ?? ''),
        ], (int)$user['id']);

        CustomField::saveValues('lead', $leadId, $_POST['custom'] ?? []);
        Response::flash('success', 'Lead captured successfully.');
        Response::redirect(route_url('leads/show', ['id' => $leadId]));
    }

    public static function show(): void
    {
        $user = Auth::requireAuth();
        $id = Validator::cleanInt($_GET['id'] ?? 0, 0);
        $lead = Lead::find($id);

        if (!$lead || !RBAC::canAccessOwner((int)$lead['owner_id'], $user)) {
            Response::flash('error', 'Lead not found or access denied.');
            Response::redirect(route_url('leads'));
        }

        Blade::render('user.leads.show', [
            'pageTitle'    => $lead['full_name'] . ' — Lead',
            'activeNav'    => 'leads',
            'user'         => $user,
            'flash'        => Response::consumeFlash(),
            'lead'         => $lead,
            'activities'   => Activity::forEntity('lead', $id),
            'customFields' => CustomField::forEntity('lead'),
            'customValues' => CustomField::valuesFor('lead', $id),
        ]);
    }

    public static function edit(): void
    {
        $user = Auth::requireAuth();
        $id = Validator::cleanInt($_GET['id'] ?? 0, 0);
        $lead = Lead::find($id);

        if (!$lead || !RBAC::canAccessOwner((int)$lead['owner_id'], $user)) {
            Response::flash('error', 'Lead not found or access denied.');
            Response::redirect(route_url('leads'));
        }

        Blade::render('user.leads.form', [
            'pageTitle'    => 'Edit Lead — ' . $lead['full_name'],
            'activeNav'    => 'leads',
            'user'         => $user,
            'flash'        => Response::consumeFlash(),
            'lead'         => $lead,
            'sources'      => AdminSettings::leadSources(true),
            'owners'       => RBAC::assignableUsers($user),
            'customFields' => CustomField::forEntity('lead'),
            'customValues' => CustomField::valuesFor('lead', $id),
        ]);
    }

    public static function update(): void
    {
        $user = Auth::requireAuth();
        Csrf::verifyOrAbort();
        $id = Validator::cleanInt($_POST['id'] ?? 0, 0);
        $lead = Lead::find($id);

        if (!$lead || !RBAC::canAccessOwner((int)$lead['owner_id'], $user)) {
            Response::flash('error', 'Lead not found or access denied.');
            Response::redirect(route_url('leads'));
        }

        $ownerId = Validator::cleanInt($_POST['owner_id'] ?? null, (int)$lead['owner_id']);
        if (!RBAC::canAccessOwner($ownerId, $user)) {
            $ownerId = (int)$lead['owner_id'];
        }

        Lead::update($id, [
            'full_name'       => Validator::cleanString($_POST['full_name'] ?? '', 140),
            'company_name'    => Validator::cleanString($_POST['company_name'] ?? '', 160),
            'email'           => Validator::cleanEmail($_POST['email'] ?? ''),
            'phone'           => Validator::cleanString($_POST['phone'] ?? '', 40),
            'job_title'       => Validator::cleanString($_POST['job_title'] ?? '', 100),
            'lead_source_id'  => Validator::cleanInt($_POST['lead_source_id'] ?? null),
            'status'          => Validator::inEnum($_POST['status'] ?? $lead['status'], ['new', 'contacted', 'qualified', 'unqualified', 'converted'], 'new'),
            'priority'        => Validator::inEnum($_POST['priority'] ?? 'medium', ['low', 'medium', 'high', 'urgent'], 'medium'),
            'estimated_value' => Validator::cleanFloat($_POST['estimated_value'] ?? 0),
            'owner_id'        => $ownerId,
            'notes'           => Validator::cleanText($_POST['notes'] ?? ''),
        ], (int)$user['id']);

        CustomField::saveValues('lead', $id, $_POST['custom'] ?? []);
        Response::flash('success', 'Lead updated successfully.');
        Response::redirect(route_url('leads/show', ['id' => $id]));
    }

    public static function convert(): void
    {
        $user = Auth::requireAuth();
        Csrf::verifyOrAbort();
        $id = Validator::cleanInt($_POST['id'] ?? 0, 0);
        $lead = Lead::find($id);

        if (!$lead || !RBAC::canAccessOwner((int)$lead['owner_id'], $user)) {
            Response::flash('error', 'Lead not found or access denied.');
            Response::redirect(route_url('leads'));
        }

        try {
            $result = Lead::convert($id, [
                'company_name' => Validator::cleanString($_POST['company_name'] ?? $lead['company_name'] ?? '', 160),
                'create_deal'  => !empty($_POST['create_deal']),
                'deal_title'   => Validator::cleanString($_POST['deal_title'] ?? '', 180),
                'deal_value'   => Validator::cleanFloat($_POST['deal_value'] ?? $lead['estimated_value'] ?? 0),
            ], (int)$user['id']);

            Response::flash('success', 'Lead converted into Contact' . ($result['company_id'] ? ', Company' : '') . ($result['deal_id'] ? ' & Deal' : '') . '!');
            Response::redirect(route_url('contacts/show', ['id' => $result['contact_id']]));
        } catch (Throwable $e) {
            Response::flash('error', 'Conversion failed: ' . $e->getMessage());
            Response::redirect(route_url('leads/show', ['id' => $id]));
        }
    }

    public static function exportCsv(): void
    {
        $user = Auth::requireAuth();
        $leads = Lead::list([], $user);

        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename="crm_leads_' . date('Y-m-d') . '.csv"');
        $out = fopen('php://output', 'w');
        fputcsv($out, ['ID', 'Full Name', 'Company', 'Email', 'Phone', 'Source', 'Status', 'Priority', 'Estimated Value', 'Owner', 'Created At']);
        foreach ($leads as $l) {
            fputcsv($out, array_map('csv_safe', [$l['id'], $l['full_name'], $l['company_name'], $l['email'], $l['phone'], $l['source_name'], $l['status'], $l['priority'], $l['estimated_value'], $l['owner_name'], $l['created_at']]));
        }
        fclose($out);
        exit;
    }

    public static function showImport(): void
    {
        $user = Auth::requireAuth();
        Blade::render('user.leads.import', [
            'pageTitle' => 'Import Leads CSV — ' . APP_NAME,
            'activeNav' => 'leads',
            'user'      => $user,
            'flash'     => Response::consumeFlash(),
            'sources'   => AdminSettings::leadSources(true),
            'owners'    => RBAC::assignableUsers($user),
        ]);
    }

    public static function importCsv(): void
    {
        $user = Auth::requireAuth();
        Csrf::verifyOrAbort();

        if (!isset($_FILES['csv_file']) || $_FILES['csv_file']['error'] !== UPLOAD_ERR_OK) {
            Response::flash('error', 'Please upload a valid CSV file.');
            Response::redirect(route_url('leads/import'));
        }

        $ownerId = Validator::cleanInt($_POST['owner_id'] ?? null, (int)$user['id']);
        if (!RBAC::canAccessOwner($ownerId, $user)) {
            $ownerId = (int)$user['id'];
        }
        $sourceId = Validator::cleanInt($_POST['lead_source_id'] ?? null);

        $handle = fopen($_FILES['csv_file']['tmp_name'], 'r');
        if (!$handle) {
            Response::flash('error', 'Could not read CSV file.');
            Response::redirect(route_url('leads/import'));
        }

        $header = fgetcsv($handle); // Skip header row
        $imported = 0;
        while (($row = fgetcsv($handle)) !== false) {
            $fullName = Validator::cleanString($row[0] ?? '', 140);
            if ($fullName === '') {
                continue;
            }
            Lead::create([
                'full_name'       => $fullName,
                'company_name'    => Validator::cleanString($row[1] ?? '', 160),
                'email'           => Validator::cleanEmail($row[2] ?? ''),
                'phone'           => Validator::cleanString($row[3] ?? '', 40),
                'job_title'       => Validator::cleanString($row[4] ?? '', 100),
                'lead_source_id'  => $sourceId,
                'status'          => 'new',
                'priority'        => Validator::inEnum(strtolower(trim($row[5] ?? 'medium')), ['low', 'medium', 'high', 'urgent'], 'medium'),
                'estimated_value' => Validator::cleanFloat($row[6] ?? 0),
                'owner_id'        => $ownerId,
                'notes'           => Validator::cleanText($row[7] ?? 'Imported via CSV'),
            ], (int)$user['id']);
            $imported++;
        }
        fclose($handle);

        Response::flash('success', "Successfully imported {$imported} lead(s) from CSV.");
        Response::redirect(route_url('leads'));
    }

    public static function autoAssign(): void
    {
        $user = Auth::requireAuth();
        Csrf::verifyOrAbort();

        if (!RBAC::isManagerOrAdmin($user)) {
            Response::flash('error', 'Only Managers and Administrators can run round-robin assignment.');
            Response::redirect(route_url('leads'));
        }

        $count = Lead::roundRobinAssign($user);
        Response::flash('success', "Round-robin assigned {$count} new lead(s) evenly across active team members.");
        Response::redirect(route_url('leads'));
    }

    public static function delete(): void
    {
        $user = Auth::requireAuth();
        Csrf::verifyOrAbort();
        $id = Validator::cleanInt($_POST['id'] ?? 0, 0);
        $lead = Lead::find($id);

        if ($lead && RBAC::canAccessOwner((int)$lead['owner_id'], $user)) {
            Lead::delete($id);
            Response::flash('success', 'Lead deleted.');
        }
        Response::redirect(route_url('leads'));
    }
}
