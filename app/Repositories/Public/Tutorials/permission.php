<?php

return [
    'slug' => 'permission',
    'path' => '/permission',
    'package' => 'libinkk/permission',
    'github' => 'https://github.com/libin-k-k/permission',
    'topic' => 'Authorization',
    'heading' => 'Laravel RBAC permission tutorial for roles, tenants, and explained denials',
    'excerpt' => 'Laravel RBAC permission checks should answer more than yes or no. This tutorial installs libinkk/permission, assigns roles, scopes a tenant, and reads the reason a request was denied.',
    'updated_at' => '2026-12-19',
    'seo_title' => 'Laravel RBAC Permission Tutorial | Libin K K',
    'seo_description' => 'Laravel RBAC permission tutorial for libinkk/permission: install commands, roles, tenant scope, ABAC limits, and explained deny reasons you can copy.',
    'primary_phrase' => 'Laravel RBAC permission',
    'problems_heading' => 'Problems this Laravel RBAC permission package solves',
    'problems_intro' => 'Most permission helpers stop at a yes or no. On a real Laravel product that is not enough. A manager can approve one invoice and not the next. The same person can edit posts in one tenant and only view them in another. I built libinkk/permission for those cases.',
    'problems' => [
        [
            'title' => 'A silent false from can()',
            'copy' => 'A denied request used to leave me guessing. explain() and permission:explain return PERMISSION_MISSING, CONDITION_FAILED, or another reason code so support can see why the write stopped.',
        ],
        [
            'title' => 'A role that is too coarse for money',
            'copy' => 'Calling someone finance does not tell you whether this invoice is under that manager limit. Attach a condition. If the amount is over the limit, or the condition throws, the decision is deny.',
        ],
        [
            'title' => 'One user, two organizations, mixed rights',
            'copy' => 'In a shared SaaS database an editor in Org A must not inherit that editor role in Org B. Tenant context scopes the assignment. Missing context denies when you require it.',
        ],
        [
            'title' => 'Cover while a manager is on leave',
            'copy' => 'Temporary grants and delegation let a cover user approve for four hours. The cover loses the ability when the window ends, when the manager revokes it, or when the manager loses invoice.approve.',
        ],
        [
            'title' => 'A hidden button with an open write route',
            'copy' => 'Blade @can only changes the UI. The POST and DELETE routes still need permission middleware or authorize() so a crafted request cannot skip the check.',
        ],
        [
            'title' => 'A revoke that still looks allowed',
            'copy' => 'Cached grants can lag after a role change. permission:cache:clear, permission:doctor, and permission:validate are the checks I run before I trust a deny in production.',
        ],
    ],
    'related_slugs' => ['oneauth', 'modular', 'api-starter'],
    'features' => [
        [
            'title' => 'RBAC and ABAC together',
            'copy' => 'Roles grant posts.create. Conditions still decide whether this invoice is under the manager limit.',
        ],
        [
            'title' => 'Tenant-scoped roles',
            'copy' => 'The same user can be an editor in one organization and a viewer in another. Missing tenant context denies when you require it.',
        ],
        [
            'title' => 'Explainable decisions',
            'copy' => 'explain() and permission:explain tell you PERMISSION_MISSING or CONDITION_FAILED instead of a silent false.',
        ],
        [
            'title' => 'Temporary access and delegation',
            'copy' => 'A grant can expire. A manager on leave can cover invoice.approve for four hours, then revoke it.',
        ],
        [
            'title' => 'Deny beats allow',
            'copy' => 'An explicit deny wins over a role allow. Wildcards stay inside one resource unless you grant a broader name on purpose.',
        ],
        [
            'title' => 'Layered cache and doctor checks',
            'copy' => 'permission:cache, permission:doctor, and permission:validate sit next to the runtime checks so a bad grant shows up before users do.',
        ],
    ],
    'toc' => [
        ['id' => 'problems', 'label' => 'Problems'],
        ['id' => 'features', 'label' => 'Features'],
        ['id' => 'install', 'label' => 'Install'],
        ['id' => 'blog-roles', 'label' => 'Blog roles'],
        ['id' => 'invoice-abac', 'label' => 'Invoice approval'],
        ['id' => 'tenants', 'label' => 'Multi-tenant SaaS'],
        ['id' => 'protect', 'label' => 'Routes and Blade'],
        ['id' => 'names', 'label' => 'Names and deny'],
        ['id' => 'checks', 'label' => 'Checks'],
        ['id' => 'commands', 'label' => 'Artisan commands'],
    ],
    'howto_steps' => [
        ['name' => 'Install the package', 'text' => 'Run composer require libinkk/permission:^1.0, then php artisan permission:install --migrate.'],
        ['name' => 'Add the user trait', 'text' => 'Add Libinkk\\Permission\\Concerns\\HasAuthorization to the authenticatable user model.'],
        ['name' => 'Define permissions and roles', 'text' => 'Create posts permissions, give editor the write abilities, and assign the role to a user.'],
        ['name' => 'Protect the write path', 'text' => 'Use permission middleware or authorize() on the controller. Blade @can only hides the link.'],
    ],
    'commands' => [
        ['label' => 'Install', 'code' => "composer require libinkk/permission:^1.0\nphp artisan permission:install --migrate"],
        ['label' => 'Health check', 'code' => 'php artisan permission:doctor'],
        ['label' => 'Create a resource', 'code' => 'php artisan permission:resource posts --actions=view,create,update,delete,publish --group=Posts'],
        ['label' => 'Explain a decision', 'code' => 'php artisan permission:explain 10 invoice.approve'],
        ['label' => 'Validate grants', 'code' => 'php artisan permission:validate'],
        ['label' => 'Warm the cache', 'code' => "php artisan permission:cache\nphp artisan permission:cache:clear"],
    ],
    'sections' => [
        [
            'id' => 'install',
            'heading' => 'Install Laravel RBAC permission and check the user model',
            'blocks' => [
                [
                    'type' => 'p',
                    'text' => 'libinkk/permission 1.1.2 supports Laravel 10 through 13. Set permission.database.primary_key to bigint, uuid, or ulid before the first migrate. Changing the key type after tables exist is a painful upgrade. The package does not own the users table. Assignments store user_type and user_id, so a second authenticatable model can hold roles later.',
                ],
                [
                    'type' => 'command',
                    'label' => 'Install and migrate',
                    'code' => "composer require libinkk/permission:^1.0\nphp artisan permission:install --migrate",
                ],
                [
                    'type' => 'p',
                    'text' => 'If you prefer to publish by hand, use the config tag and then migrate.',
                ],
                [
                    'type' => 'command',
                    'label' => 'Publish config',
                    'code' => "php artisan vendor:publish --tag=libinkk-permission-config\nphp artisan migrate",
                ],
                [
                    'type' => 'code',
                    'label' => 'Add HasAuthorization to the user model',
                    'language' => 'php',
                    'code' => <<<'PHP'
use Illuminate\Foundation\Auth\User as Authenticatable;
use Libinkk\Permission\Concerns\HasAuthorization;

class User extends Authenticatable
{
    use HasAuthorization;
}
PHP,
                ],
                [
                    'type' => 'command',
                    'label' => 'Run the doctor',
                    'code' => 'php artisan permission:doctor',
                ],
            ],
        ],
        [
            'id' => 'blog-roles',
            'heading' => 'Give editors write access and keep delete with admin',
            'blocks' => [
                [
                    'type' => 'p',
                    'text' => 'Start with a blog. Editors write posts. Admins delete. Guests do neither. Names stay resource.action so middleware and explain() talk about the same ability. Gate::before handles those dotted names. Other abilities still fall through to Laravel policies.',
                ],
                [
                    'type' => 'command',
                    'label' => 'Create post permissions',
                    'code' => 'php artisan permission:resource posts --actions=view,create,update,delete,publish --group=Posts',
                ],
                [
                    'type' => 'code',
                    'label' => 'Create roles and assign an editor',
                    'language' => 'php',
                    'code' => <<<'PHP'
use Libinkk\Permission\Permissions\Permission;
use Libinkk\Permission\Roles\Role;

Permission::crud('posts');
Permission::define('posts.publish', ['group' => 'Posts']);

Role::findOrCreate('viewer')->givePermissionTo('posts.view');
Role::findOrCreate('editor')->givePermissionTo('posts.view', 'posts.create', 'posts.update');
Role::findOrCreate('admin')->givePermissionTo('posts.*');

$editor = User::find(1);
$editor->assignRole('editor');

$editor->can('posts.update'); // true
$editor->can('posts.delete'); // false
$editor->explain('posts.delete');
PHP,
                ],
            ],
        ],
        [
            'id' => 'invoice-abac',
            'heading' => 'Approve an invoice only under the manager limit',
            'blocks' => [
                [
                    'type' => 'p',
                    'text' => 'A role named finance is too coarse when one manager may approve 20,000 and another may not. Attach a condition. If the condition throws, the decision is deny.',
                ],
                [
                    'type' => 'code',
                    'label' => 'Define the approval condition',
                    'language' => 'php',
                    'code' => <<<'PHP'
use Libinkk\Permission\Conditions\Condition;
use Libinkk\Permission\Permissions\Permission;

Permission::define('invoice.approve', ['group' => 'Finance', 'is_dangerous' => true]);

Condition::define('within_approval_limit', function ($user, $invoice) {
    return (int) $invoice->amount <= (int) $user->approval_limit;
});

Permission::define('invoice.approve')->when('within_approval_limit');

$manager = User::find(10);
$manager->givePermissionTo('invoice.approve');
$manager->approval_limit = 50_000;
$manager->save();

$ok = Invoice::query()->create(['amount' => 20_000]);
$over = Invoice::query()->create(['amount' => 125_000]);

$manager->can('invoice.approve', $ok);   // true
$manager->can('invoice.approve', $over); // false
PHP,
                ],
                [
                    'type' => 'code',
                    'label' => 'Delegate approval for four hours',
                    'language' => 'php',
                    'code' => <<<'PHP'
$cover = User::find(11);

$delegation = $manager->delegate(
    'invoice.approve',
    to: $cover,
    until: now()->addHours(4),
    reason: 'On leave',
    resource: $ok,
);

$cover->can('invoice.approve', $ok); // true until expiry or revoke
$manager->revokeDelegation($delegation);
PHP,
                ],
                [
                    'type' => 'note',
                    'text' => 'Only the delegator can revoke. Self-delegation is rejected. If the manager later loses invoice.approve, the cover user loses it too.',
                ],
            ],
        ],
        [
            'id' => 'tenants',
            'heading' => 'Keep tenant roles apart in a shared Laravel app',
            'blocks' => [
                [
                    'type' => 'p',
                    'text' => 'In a multi-tenant SaaS product the same person can edit posts in Org A and only view them in Org B. Enable teams, require context, and set the tenant on every request. Queue jobs must set it again.',
                ],
                [
                    'type' => 'code',
                    'label' => 'Enable tenant context',
                    'language' => 'php',
                    'code' => <<<'PHP'
// config/permission.php
'teams' => [
    'enabled' => true,
    'require_context' => true,
],
PHP,
                ],
                [
                    'type' => 'code',
                    'label' => 'Assign roles per organization',
                    'language' => 'php',
                    'code' => <<<'PHP'
use Libinkk\Permission\Authorization\AuthorizationContext;

$user->assignRole('editor', $orgA);
$user->assignRole('viewer', $orgB);

AuthorizationContext::tenant($orgA);
$user->can('posts.create'); // editor in A

AuthorizationContext::switch($orgB);
$user->can('posts.create'); // viewer in B
PHP,
                ],
            ],
        ],
        [
            'id' => 'protect',
            'heading' => 'Protect the route, then hide the button',
            'blocks' => [
                [
                    'type' => 'p',
                    'text' => 'Blade, Vue, React, and Filament only change the UI. The write path still has to go through Laravel, then this package, then ALLOW or DENY. I hide the New post link for editors who cannot create, and I still put permission:posts.create on the route.',
                ],
                [
                    'type' => 'code',
                    'label' => 'Middleware on the write routes',
                    'language' => 'php',
                    'code' => <<<'PHP'
Route::post('/posts', [PostController::class, 'store'])
    ->middleware(['auth', 'permission:posts.create']);

Route::delete('/posts/{post}', [PostController::class, 'destroy'])
    ->middleware(['auth', 'permission:posts.delete']);
PHP,
                ],
                [
                    'type' => 'code',
                    'label' => 'Hide the create link',
                    'language' => 'blade',
                    'code' => <<<'BLADE'
@can('posts.create')
    <a href="{{ route('posts.create') }}">New post</a>
@endcan
BLADE,
                ],
                [
                    'type' => 'code',
                    'label' => 'Authorize in the controller',
                    'language' => 'php',
                    'code' => <<<'PHP'
public function store(Request $request)
{
    $this->authorize('posts.create');

    Post::query()->create($request->validated());
}
PHP,
                ],
            ],
        ],
        [
            'id' => 'names',
            'heading' => 'Name permissions, inherit roles, and let deny win',
            'blocks' => [
                [
                    'type' => 'p',
                    'text' => 'Keep names as resource.action. posts.view, posts.create, and invoice.approve stay readable in middleware, Blade, and explain(). A resource wildcard such as posts.* covers deeper names under posts. It does not grant invoices.view. A lone * matches everything. I avoid it.',
                ],
                [
                    'type' => 'code',
                    'label' => 'Wildcard, inherit, and deny',
                    'language' => 'php',
                    'code' => <<<'PHP'
$role->givePermissionTo('posts.*');
$user->can('posts.delete'); // true
$user->can('invoices.view'); // false

Role::inherit('admin', 'manager');
Role::inherit('manager', 'editor');

$user->denyPermissionTo('posts.delete'); // beats a role allow
$role->denyPermissionTo('posts.publish');
PHP,
                ],
                [
                    'type' => 'ul',
                    'items' => [
                        'Exact matches beat wildcards.',
                        'Default order is explicit deny, explicit allow, role deny, role allow, inherited deny, inherited allow, then default deny.',
                        'Circular inheritance throws and permission:validate reports it.',
                        'System rows marked is_system cannot be deleted or left unprotected.',
                    ],
                ],
                [
                    'type' => 'p',
                    'text' => 'Ownership is another condition. posts.update.own can pass only when post.author_id matches the current user. Pass the model into can() or the condition has nothing to read.',
                ],
                [
                    'type' => 'code',
                    'label' => 'Own-post update condition',
                    'language' => 'php',
                    'code' => <<<'PHP'
Permission::define('posts.update.own')
    ->when(fn ($user, $post) => $post->author_id === $user->id);

$user->can('posts.update.own', $post);
PHP,
                ],
            ],
        ],
        [
            'id' => 'checks',
            'heading' => 'Check a deny before you blame the user',
            'blocks' => [
                [
                    'type' => 'p',
                    'text' => 'When every check returns false, I start with permission.enabled, the HasAuthorization trait, and permission:doctor. Tenant denies usually mean AuthorizationContext::tenant() never ran on that request, or a queue job forgot to set it again.',
                ],
                [
                    'type' => 'ul',
                    'items' => [
                        'Stale allow after a revoke: run permission:cache:clear and confirm the after-commit hook ran.',
                        'Delegation fails when the manager cannot currently can() the permission, the window expired, the target is the same user, or the cover tries to re-delegate.',
                        'permission:explain returns 404 while debug.enabled is false. That default is intentional.',
                        'Frontend permission routes stay off until frontend.enabled is true.',
                    ],
                ],
                [
                    'type' => 'command',
                    'label' => 'Doctor, validate, and explain',
                    'code' => "php artisan permission:doctor --json\nphp artisan permission:validate\nphp artisan permission:explain 10 posts.delete --json",
                ],
                [
                    'type' => 'note',
                    'text' => 'Audit rows are append-only. Eloquent throws AuditImmutableException on update or delete, and database triggers block raw SQL changes on SQLite, MySQL, MariaDB, and PostgreSQL.',
                ],
            ],
        ],
    ],
];
