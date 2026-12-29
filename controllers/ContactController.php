<?php
declare(strict_types=1);

final class ContactController
{
    public static function index(): void
    {
        $user = Auth::requireAuth();
        $filters = [
            'search'     => Validator::cleanString($_GET['search'] ?? ''),
            'status'     => Validator::cleanString($_GET['status'] ?? ''),
            'company_id' => Validator::cleanInt($_GET['company_id'] ?? null),
        ];

        Blade::render('user.contacts.index', [
            'pageTitle' => 'Contacts — ' . APP_NAME,
            'activeNav' => 'contacts',
            'user'      => $user,
            'flash'     => Response::consumeFlash(),
            'contacts'  => Contact::list($filters, $user),
            'companies' => Company::allForSelect($user),
            'filters'   => $filters,
        ]);
    }

    public static function create(): void
    {
        $user = Auth::requireAuth();
        Blade::render('user.contacts.form', [
            'pageTitle'    => 'New Contact — ' . APP_NAME,
            'activeNav'    => 'contacts',
            'user'         => $user,
            'flash'        => Response::consumeFlash(),
            'contact'      => null,
            'companies'    => Company::allForSelect($user),
            'sources'      => AdminSettings::leadSources(true),
            'owners'       => RBAC::assignableUsers($user),
            'customFields' => CustomField::forEntity('contact'),
            'customValues' => [],
        ]);
    }

    public static function store(): void
    {
        $user = Auth::requireAuth();
        Csrf::verifyOrAbort();

        $firstName = Validator::cleanString($_POST['first_name'] ?? '', 80);
        $lastName  = Validator::cleanString($_POST['last_name'] ?? '', 80);
        if ($firstName === '' || $lastName === '') {
            Response::flash('error', 'First and last name are required.');
            Response::redirect(route_url('contacts/create'));
        }

        $ownerId = Validator::cleanInt($_POST['owner_id'] ?? null, (int)$user['id']);
        if (!RBAC::canAccessOwner($ownerId, $user)) {
            $ownerId = (int)$user['id'];
        }

        $id = Contact::create([
            'company_id'     => Validator::cleanInt($_POST['company_id'] ?? null),
            'first_name'     => $firstName,
            'last_name'      => $lastName,
            'email'          => Validator::cleanEmail($_POST['email'] ?? ''),
            'phone'          => Validator::cleanString($_POST['phone'] ?? '', 40),
            'mobile'         => Validator::cleanString($_POST['mobile'] ?? '', 40),
            'job_title'      => Validator::cleanString($_POST['job_title'] ?? '', 100),
            'department'     => Validator::cleanString($_POST['department'] ?? '', 100),
            'lead_source_id' => Validator::cleanInt($_POST['lead_source_id'] ?? null),
            'owner_id'       => $ownerId,
            'status'         => Validator::inEnum($_POST['status'] ?? 'active', ['active', 'inactive', 'vip'], 'active'),
            'address'        => Validator::cleanText($_POST['address'] ?? ''),
            'notes'          => Validator::cleanText($_POST['notes'] ?? ''),
        ], (int)$user['id']);

        CustomField::saveValues('contact', $id, $_POST['custom'] ?? []);
        Response::flash('success', 'Contact created successfully.');
        Response::redirect(route_url('contacts/show', ['id' => $id]));
    }

    public static function show(): void
    {
        $user = Auth::requireAuth();
        $id = Validator::cleanInt($_GET['id'] ?? 0, 0);
        $contact = Contact::find($id);

        if (!$contact || !RBAC::canAccessOwner((int)$contact['owner_id'], $user)) {
            Response::flash('error', 'Contact not found or access denied.');
            Response::redirect(route_url('contacts'));
        }

        Blade::render('user.contacts.show', [
            'pageTitle'    => $contact['first_name'] . ' ' . $contact['last_name'] . ' — Contact',
            'activeNav'    => 'contacts',
            'user'         => $user,
            'flash'        => Response::consumeFlash(),
            'contact'      => $contact,
            'deals'        => Contact::deals($id),
            'activities'   => Activity::forEntity('contact', $id),
            'customFields' => CustomField::forEntity('contact'),
            'customValues' => CustomField::valuesFor('contact', $id),
        ]);
    }

    public static function edit(): void
    {
        $user = Auth::requireAuth();
        $id = Validator::cleanInt($_GET['id'] ?? 0, 0);
        $contact = Contact::find($id);

        if (!$contact || !RBAC::canAccessOwner((int)$contact['owner_id'], $user)) {
            Response::flash('error', 'Contact not found or access denied.');
            Response::redirect(route_url('contacts'));
        }

        Blade::render('user.contacts.form', [
            'pageTitle'    => 'Edit Contact — ' . $contact['first_name'],
            'activeNav'    => 'contacts',
            'user'         => $user,
            'flash'        => Response::consumeFlash(),
            'contact'      => $contact,
            'companies'    => Company::allForSelect($user),
            'sources'      => AdminSettings::leadSources(true),
            'owners'       => RBAC::assignableUsers($user),
            'customFields' => CustomField::forEntity('contact'),
            'customValues' => CustomField::valuesFor('contact', $id),
        ]);
    }

    public static function update(): void
    {
        $user = Auth::requireAuth();
        Csrf::verifyOrAbort();
        $id = Validator::cleanInt($_POST['id'] ?? 0, 0);
        $contact = Contact::find($id);

        if (!$contact || !RBAC::canAccessOwner((int)$contact['owner_id'], $user)) {
            Response::flash('error', 'Contact not found or access denied.');
            Response::redirect(route_url('contacts'));
        }

        Contact::update($id, [
            'company_id'     => Validator::cleanInt($_POST['company_id'] ?? null),
            'first_name'     => Validator::cleanString($_POST['first_name'] ?? '', 80),
            'last_name'      => Validator::cleanString($_POST['last_name'] ?? '', 80),
            'email'          => Validator::cleanEmail($_POST['email'] ?? ''),
            'phone'          => Validator::cleanString($_POST['phone'] ?? '', 40),
            'mobile'         => Validator::cleanString($_POST['mobile'] ?? '', 40),
            'job_title'      => Validator::cleanString($_POST['job_title'] ?? '', 100),
            'department'     => Validator::cleanString($_POST['department'] ?? '', 100),
            'lead_source_id' => Validator::cleanInt($_POST['lead_source_id'] ?? null),
            'owner_id'       => Validator::cleanInt($_POST['owner_id'] ?? null, (int)$contact['owner_id']),
            'status'         => Validator::inEnum($_POST['status'] ?? 'active', ['active', 'inactive', 'vip'], 'active'),
            'address'        => Validator::cleanText($_POST['address'] ?? ''),
            'notes'          => Validator::cleanText($_POST['notes'] ?? ''),
        ]);

        CustomField::saveValues('contact', $id, $_POST['custom'] ?? []);
        Response::flash('success', 'Contact updated.');
        Response::redirect(route_url('contacts/show', ['id' => $id]));
    }

    public static function exportCsv(): void
    {
        $user = Auth::requireAuth();
        $contacts = Contact::list([], $user);

        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename="crm_contacts_' . date('Y-m-d') . '.csv"');
        $out = fopen('php://output', 'w');
        fputcsv($out, ['ID', 'First Name', 'Last Name', 'Company', 'Email', 'Phone', 'Job Title', 'Status', 'Owner', 'Created At']);
        foreach ($contacts as $c) {
            fputcsv($out, array_map('csv_safe', [$c['id'], $c['first_name'], $c['last_name'], $c['company_name'], $c['email'], $c['phone'], $c['job_title'], $c['status'], $c['owner_name'], $c['created_at']]));
        }
        fclose($out);
        exit;
    }

    public static function delete(): void
    {
        $user = Auth::requireAuth();
        Csrf::verifyOrAbort();
        $id = Validator::cleanInt($_POST['id'] ?? 0, 0);
        $contact = Contact::find($id);

        if ($contact && RBAC::canAccessOwner((int)$contact['owner_id'], $user)) {
            Contact::delete($id);
            Response::flash('success', 'Contact deleted.');
        }
        Response::redirect(route_url('contacts'));
    }
}
