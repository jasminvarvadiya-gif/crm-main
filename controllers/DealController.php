<?php
declare(strict_types=1);

final class DealController
{
    public static function index(): void
    {
        $user = Auth::requireAuth();
        $filters = [
            'search'   => Validator::cleanString($_GET['search'] ?? ''),
            'stage_id' => Validator::cleanInt($_GET['stage_id'] ?? null),
            'priority' => Validator::cleanString($_GET['priority'] ?? ''),
        ];

        $stages = AdminSettings::pipelineStages(true);
        $deals  = Deal::list($filters, $user);

        // Group deals by stage_id for Kanban board
        $board = [];
        foreach ($stages as $s) {
            $board[(int)$s['id']] = [
                'stage' => $s,
                'deals' => [],
                'total' => 0.0,
            ];
        }
        foreach ($deals as $d) {
            $sid = (int)$d['stage_id'];
            if (isset($board[$sid])) {
                $board[$sid]['deals'][] = $d;
                $board[$sid]['total'] += (float)$d['value'];
            }
        }

        Blade::render('user.deals.index', [
            'pageTitle' => 'Sales Pipeline & Deals — ' . APP_NAME,
            'activeNav' => 'deals',
            'user'      => $user,
            'flash'     => Response::consumeFlash(),
            'stages'    => $stages,
            'deals'     => $deals,
            'board'     => $board,
            'filters'   => $filters,
        ]);
    }

    public static function create(): void
    {
        $user = Auth::requireAuth();
        Blade::render('user.deals.form', [
            'pageTitle'    => 'New Deal — ' . APP_NAME,
            'activeNav'    => 'deals',
            'user'         => $user,
            'flash'        => Response::consumeFlash(),
            'deal'         => null,
            'stages'       => AdminSettings::pipelineStages(true),
            'companies'    => Company::allForSelect($user),
            'contacts'     => Contact::allForSelect($user),
            'owners'       => RBAC::assignableUsers($user),
            'customFields' => CustomField::forEntity('deal'),
            'customValues' => [],
        ]);
    }

    public static function store(): void
    {
        $user = Auth::requireAuth();
        Csrf::verifyOrAbort();

        $title = Validator::cleanString($_POST['title'] ?? '', 180);
        if ($title === '') {
            Response::flash('error', 'Deal title is required.');
            Response::redirect(route_url('deals/create'));
        }

        $ownerId = Validator::cleanInt($_POST['owner_id'] ?? null, (int)$user['id']);
        if (!RBAC::canAccessOwner($ownerId, $user)) {
            $ownerId = (int)$user['id'];
        }

        $id = Deal::create([
            'title'               => $title,
            'company_id'          => Validator::cleanInt($_POST['company_id'] ?? null),
            'contact_id'          => Validator::cleanInt($_POST['contact_id'] ?? null),
            'stage_id'            => Validator::cleanInt($_POST['stage_id'] ?? 1, 1),
            'value'               => Validator::cleanFloat($_POST['value'] ?? 0),
            'priority'            => Validator::inEnum($_POST['priority'] ?? 'medium', ['low', 'medium', 'high', 'urgent'], 'medium'),
            'expected_close_date' => Validator::cleanString($_POST['expected_close_date'] ?? '', 20) ?: null,
            'lost_reason'         => Validator::cleanString($_POST['lost_reason'] ?? '', 255),
            'owner_id'            => $ownerId,
            'description'         => Validator::cleanText($_POST['description'] ?? ''),
        ], (int)$user['id']);

        CustomField::saveValues('deal', $id, $_POST['custom'] ?? []);
        Response::flash('success', 'Deal created in pipeline.');
        Response::redirect(route_url('deals/show', ['id' => $id]));
    }

    public static function show(): void
    {
        $user = Auth::requireAuth();
        $id = Validator::cleanInt($_GET['id'] ?? 0, 0);
        $deal = Deal::find($id);

        if (!$deal || !RBAC::canAccessOwner((int)$deal['owner_id'], $user)) {
            Response::flash('error', 'Deal not found or access denied.');
            Response::redirect(route_url('deals'));
        }

        Blade::render('user.deals.show', [
            'pageTitle'    => $deal['title'] . ' — Deal',
            'activeNav'    => 'deals',
            'user'         => $user,
            'flash'        => Response::consumeFlash(),
            'deal'         => $deal,
            'stages'       => AdminSettings::pipelineStages(true),
            'activities'   => Activity::forEntity('deal', $id),
            'customFields' => CustomField::forEntity('deal'),
            'customValues' => CustomField::valuesFor('deal', $id),
        ]);
    }

    public static function edit(): void
    {
        $user = Auth::requireAuth();
        $id = Validator::cleanInt($_GET['id'] ?? 0, 0);
        $deal = Deal::find($id);

        if (!$deal || !RBAC::canAccessOwner((int)$deal['owner_id'], $user)) {
            Response::flash('error', 'Deal not found or access denied.');
            Response::redirect(route_url('deals'));
        }

        Blade::render('user.deals.form', [
            'pageTitle'    => 'Edit Deal — ' . $deal['title'],
            'activeNav'    => 'deals',
            'user'         => $user,
            'flash'        => Response::consumeFlash(),
            'deal'         => $deal,
            'stages'       => AdminSettings::pipelineStages(true),
            'companies'    => Company::allForSelect($user),
            'contacts'     => Contact::allForSelect($user),
            'owners'       => RBAC::assignableUsers($user),
            'customFields' => CustomField::forEntity('deal'),
            'customValues' => CustomField::valuesFor('deal', $id),
        ]);
    }

    public static function update(): void
    {
        $user = Auth::requireAuth();
        Csrf::verifyOrAbort();
        $id = Validator::cleanInt($_POST['id'] ?? 0, 0);
        $deal = Deal::find($id);

        if (!$deal || !RBAC::canAccessOwner((int)$deal['owner_id'], $user)) {
            Response::flash('error', 'Deal not found or access denied.');
            Response::redirect(route_url('deals'));
        }

        Deal::update($id, [
            'title'               => Validator::cleanString($_POST['title'] ?? '', 180),
            'company_id'          => Validator::cleanInt($_POST['company_id'] ?? null),
            'contact_id'          => Validator::cleanInt($_POST['contact_id'] ?? null),
            'stage_id'            => Validator::cleanInt($_POST['stage_id'] ?? (int)$deal['stage_id'], (int)$deal['stage_id']),
            'value'               => Validator::cleanFloat($_POST['value'] ?? 0),
            'priority'            => Validator::inEnum($_POST['priority'] ?? 'medium', ['low', 'medium', 'high', 'urgent'], 'medium'),
            'expected_close_date' => Validator::cleanString($_POST['expected_close_date'] ?? '', 20) ?: null,
            'lost_reason'         => Validator::cleanString($_POST['lost_reason'] ?? '', 255),
            'owner_id'            => Validator::cleanInt($_POST['owner_id'] ?? null, (int)$deal['owner_id']),
            'description'         => Validator::cleanText($_POST['description'] ?? ''),
        ], (int)$user['id']);

        CustomField::saveValues('deal', $id, $_POST['custom'] ?? []);
        Response::flash('success', 'Deal updated.');
        Response::redirect(route_url('deals/show', ['id' => $id]));
    }

    public static function moveStage(): void
    {
        $user = Auth::requireAuth();
        Csrf::verifyOrAbort();

        $dealId  = Validator::cleanInt($_POST['deal_id'] ?? 0, 0);
        $stageId = Validator::cleanInt($_POST['stage_id'] ?? 0, 0);
        $deal    = Deal::find($dealId);

        if (!$deal || !RBAC::canAccessOwner((int)$deal['owner_id'], $user)) {
            Response::json(['ok' => false, 'error' => 'Deal not found or access denied.'], 403);
        }

        $ok = Deal::moveStage($dealId, $stageId, (int)$user['id']);
        Response::json(['ok' => $ok]);
    }

    public static function delete(): void
    {
        $user = Auth::requireAuth();
        Csrf::verifyOrAbort();
        $id = Validator::cleanInt($_POST['id'] ?? 0, 0);
        $deal = Deal::find($id);

        if ($deal && RBAC::canAccessOwner((int)$deal['owner_id'], $user)) {
            Deal::delete($id);
            Response::flash('success', 'Deal deleted.');
        }
        Response::redirect(route_url('deals'));
    }
}
