<?php
declare(strict_types=1);

final class CompanyController
{
    public static function index(): void
    {
        $user = Auth::requireAuth();
        $search = Validator::cleanString($_GET['search'] ?? '');

        Blade::render('user.companies.index', [
            'pageTitle' => 'Companies — ' . APP_NAME,
            'activeNav' => 'companies',
            'user'      => $user,
            'flash'     => Response::consumeFlash(),
            'companies' => Company::list($search, $user),
            'search'    => $search,
        ]);
    }

    public static function create(): void
    {
        $user = Auth::requireAuth();
        Blade::render('user.companies.form', [
            'pageTitle'    => 'New Company — ' . APP_NAME,
            'activeNav'    => 'companies',
            'user'         => $user,
            'flash'        => Response::consumeFlash(),
            'company'      => null,
            'owners'       => RBAC::assignableUsers($user),
            'customFields' => CustomField::forEntity('company'),
            'customValues' => [],
        ]);
    }

    public static function store(): void
    {
        $user = Auth::requireAuth();
        Csrf::verifyOrAbort();

        $name = Validator::cleanString($_POST['name'] ?? '', 160);
        if ($name === '') {
            Response::flash('error', 'Company name is required.');
            Response::redirect(route_url('companies/create'));
        }

        $ownerId = Validator::cleanInt($_POST['owner_id'] ?? null, (int)$user['id']);
        if (!RBAC::canAccessOwner($ownerId, $user)) {
            $ownerId = (int)$user['id'];
        }

        $id = Company::create([
            'name'           => $name,
            'industry'       => Validator::cleanString($_POST['industry'] ?? '', 100),
            'website'        => Validator::cleanString($_POST['website'] ?? '', 200),
            'phone'          => Validator::cleanString($_POST['phone'] ?? '', 40),
            'email'          => Validator::cleanEmail($_POST['email'] ?? ''),
            'address'        => Validator::cleanText($_POST['address'] ?? ''),
            'city'           => Validator::cleanString($_POST['city'] ?? '', 100),
            'country'        => Validator::cleanString($_POST['country'] ?? '', 100),
            'annual_revenue' => $_POST['annual_revenue'] ?? null,
            'employee_count' => $_POST['employee_count'] ?? null,
            'owner_id'       => $ownerId,
            'notes'          => Validator::cleanText($_POST['notes'] ?? ''),
        ], (int)$user['id']);

        CustomField::saveValues('company', $id, $_POST['custom'] ?? []);
        Response::flash('success', 'Company created.');
        Response::redirect(route_url('companies/show', ['id' => $id]));
    }

    public static function show(): void
    {
        $user = Auth::requireAuth();
        $id = Validator::cleanInt($_GET['id'] ?? 0, 0);
        $company = Company::find($id);

        if (!$company || !RBAC::canAccessOwner((int)$company['owner_id'], $user)) {
            Response::flash('error', 'Company not found or access denied.');
            Response::redirect(route_url('companies'));
        }

        Blade::render('user.companies.show', [
            'pageTitle'    => $company['name'] . ' — Company',
            'activeNav'    => 'companies',
            'user'         => $user,
            'flash'        => Response::consumeFlash(),
            'company'      => $company,
            'contacts'     => Company::contacts($id),
            'deals'        => Company::deals($id),
            'activities'   => Activity::forCompanyAccount($id),
            'customFields' => CustomField::forEntity('company'),
            'customValues' => CustomField::valuesFor('company', $id),
        ]);
    }

    public static function edit(): void
    {
        $user = Auth::requireAuth();
        $id = Validator::cleanInt($_GET['id'] ?? 0, 0);
        $company = Company::find($id);

        if (!$company || !RBAC::canAccessOwner((int)$company['owner_id'], $user)) {
            Response::flash('error', 'Company not found or access denied.');
            Response::redirect(route_url('companies'));
        }

        Blade::render('user.companies.form', [
            'pageTitle'    => 'Edit Company — ' . $company['name'],
            'activeNav'    => 'companies',
            'user'         => $user,
            'flash'        => Response::consumeFlash(),
            'company'      => $company,
            'owners'       => RBAC::assignableUsers($user),
            'customFields' => CustomField::forEntity('company'),
            'customValues' => CustomField::valuesFor('company', $id),
        ]);
    }

    public static function update(): void
    {
        $user = Auth::requireAuth();
        Csrf::verifyOrAbort();
        $id = Validator::cleanInt($_POST['id'] ?? 0, 0);
        $company = Company::find($id);

        if (!$company || !RBAC::canAccessOwner((int)$company['owner_id'], $user)) {
            Response::flash('error', 'Company not found or access denied.');
            Response::redirect(route_url('companies'));
        }

        Company::update($id, [
            'name'           => Validator::cleanString($_POST['name'] ?? '', 160),
            'industry'       => Validator::cleanString($_POST['industry'] ?? '', 100),
            'website'        => Validator::cleanString($_POST['website'] ?? '', 200),
            'phone'          => Validator::cleanString($_POST['phone'] ?? '', 40),
            'email'          => Validator::cleanEmail($_POST['email'] ?? ''),
            'address'        => Validator::cleanText($_POST['address'] ?? ''),
            'city'           => Validator::cleanString($_POST['city'] ?? '', 100),
            'country'        => Validator::cleanString($_POST['country'] ?? '', 100),
            'annual_revenue' => $_POST['annual_revenue'] ?? null,
            'employee_count' => $_POST['employee_count'] ?? null,
            'owner_id'       => Validator::cleanInt($_POST['owner_id'] ?? null, (int)$company['owner_id']),
            'notes'          => Validator::cleanText($_POST['notes'] ?? ''),
        ]);

        CustomField::saveValues('company', $id, $_POST['custom'] ?? []);
        Response::flash('success', 'Company updated.');
        Response::redirect(route_url('companies/show', ['id' => $id]));
    }

    public static function delete(): void
    {
        $user = Auth::requireAuth();
        Csrf::verifyOrAbort();
        $id = Validator::cleanInt($_POST['id'] ?? 0, 0);
        $company = Company::find($id);

        if ($company && RBAC::canAccessOwner((int)$company['owner_id'], $user)) {
            Company::delete($id);
            Response::flash('success', 'Company deleted.');
        }
        Response::redirect(route_url('companies'));
    }
}
