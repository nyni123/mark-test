<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\dashboard\Analytics;
use App\Http\Controllers\layouts\WithoutMenu;
use App\Http\Controllers\layouts\WithoutNavbar;
use App\Http\Controllers\layouts\Fluid;
use App\Http\Controllers\layouts\Container;
use App\Http\Controllers\layouts\Blank;
use App\Http\Controllers\pages\AccountSettingsAccount;
use App\Http\Controllers\pages\AccountSettingsNotifications;
use App\Http\Controllers\campaigns_user\CampaignUserController;
use App\Http\Controllers\pages\AccountSettingsConnections;
use App\Http\Controllers\pages\MiscError;
use App\Http\Controllers\campaigns\CampaignsController;
use App\Http\Controllers\pages\MiscUnderMaintenance;
use App\Http\Controllers\authentications\LoginBasic;
use App\Http\Controllers\authentications\RegisterBasic;
use App\Http\Controllers\authentications\ForgotPasswordBasic;
use App\Http\Controllers\authentications\ResetPasswordBasic;
use App\Http\Controllers\authentications\CreatorAuth;
use App\Http\Controllers\cards\CardBasic;
use App\Http\Controllers\user_interface\Accordion;
use App\Http\Controllers\user_interface\Alerts;
use App\Http\Controllers\user_interface\Badges;
use App\Http\Controllers\user_interface\Buttons;
use App\Http\Controllers\user_interface\Carousel;
use App\Http\Controllers\user_interface\Collapse;
use App\Http\Controllers\user_interface\Dropdowns;
use App\Http\Controllers\user_interface\Footer;
use App\Http\Controllers\user_interface\ListGroups;
use App\Http\Controllers\user_interface\Modals;
use App\Http\Controllers\user_interface\Navbar;
use App\Http\Controllers\user_interface\Offcanvas;
use App\Http\Controllers\user_interface\PaginationBreadcrumbs;
use App\Http\Controllers\user_interface\Progress;
use App\Http\Controllers\user_interface\Spinners;
use App\Http\Controllers\user_interface\TabsPills;
use App\Http\Controllers\user_interface\Toasts;
use App\Http\Controllers\user_interface\TooltipsPopovers;
use App\Http\Controllers\user_interface\Typography;
use App\Http\Controllers\extended_ui\PerfectScrollbar;
use App\Http\Controllers\extended_ui\TextDivider;
use App\Http\Controllers\icons\MdiIcons;
use App\Http\Controllers\form_elements\BasicInput;
use App\Http\Controllers\form_elements\InputGroups;
use App\Http\Controllers\form_layouts\VerticalForm;
use App\Http\Controllers\form_layouts\HorizontalForm;
use App\Http\Controllers\tables\Basic as TablesBasic;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\user\UserController;
use App\Http\Controllers\campaigns\DeliverableController;
use App\Http\Controllers\campaigns\DeliverableGuidelinesController;
use App\Http\Controllers\campaigns\DeliverableBudgetsController;
use App\Http\Controllers\campaigns\CampaignCreatorFavoriteController;
use App\Http\Controllers\campaigns\ContentSubmissionController;
use App\Http\Controllers\chat\ChatController;
use Illuminate\Support\Facades\Broadcast;
use App\Http\Controllers\PusherController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\SettingsController;
// // authentication
Route::middleware('guest')->group(function () { // middleware for guest
    Route::get('/login', [LoginBasic::class, 'index'])->name('login');
    Route::post('/login', [LoginBasic::class, 'login'])->name('auth-login');
    Route::post('/verify-credentials', [LoginBasic::class, 'verifyCredentials'])->name('verify-credentials');
    Route::get('/register', [RegisterBasic::class, 'index'])->name('register');
    Route::post('/register-post', [RegisterBasic::class, 'register'])->name('auth-register');
    Route::get('/forgot-password', [ForgotPasswordBasic::class, 'index'])->name('reset-password');
    Route::post('/forgot-password', [ForgotPasswordBasic::class, 'post'])->name('auth-reset-password');
    // Add this for handling the reset token
    Route::get('/reset-password/{token}', [ResetPasswordBasic::class, 'index'])->name('password.reset');
    Route::post('/reset-password', [ResetPasswordBasic::class, 'post'])->name('password.update');
});

Route::middleware('auth')->group(function () {

    // Main Page Route


    Route::get('/', [Analytics::class, 'index'])->name('dashboard');
    Route::get('/template', [Analytics::class, 'index'])->name('dashboard-analytics');

    // code by tayyab
    Route::get('/users', [UserController::class, 'index'])->name('users.index');
    Route::get('/users/add', [UserController::class, 'add'])->name('users.add');
    Route::post('/users/store', [UserController::class, 'store'])->name('users.store');
    Route::get('/users/edit/{id}', [UserController::class, 'edit'])->name('users.edit');
    Route::post('users/update/{id}', [UserController::class, 'update'])->name('users.update');
    Route::delete('users/delete/{id}', [UserController::class, 'destroy'])->name('users.destroy');
    Route::get('/users/search', [UserController::class, 'search'])->name('users.search');
    Route::post('/users/verify', [UserController::class, 'verifyUser'])->name('users.verify-user');
    Route::post('/users/update-security-questions', [UserController::class, 'updateSecurityQuestions'])->name('users.update-security-questions');

    // code by tayyab
    // Campaign module


    Route::get('/campaigns', [CampaignsController::class, 'index'])->name('campaigns.index');
    Route::get('/campaigns/add', [CampaignsController::class, 'createShow'])->name('campaigns.add');

    Route::post('/campaigns/create', [CampaignsController::class, 'create'])->name('campaigns.create');
    Route::post('/campaigns/update', [CampaignsController::class, 'update'])->name('campaigns.update');

    Route::post('/campaigns-users/store', [CampaignUserController::class, 'store'])->name('campaigns_users.store');
    Route::put('/campaigns-users/{id}', [CampaignUserController::class, 'update'])->name('campaigns_users.update');
    Route::delete('/campaigns-users/creator/{id}/campaign/{campaignId}', [CampaignUserController::class, 'destroy'])->name('campaigns_users.destroy');

    Route::get('/campaigns/edit/{id}', [CampaignsController::class, 'editShow'])->name('campaigns.edit');
    Route::put('/campaigns/{id}', [CampaignsController::class, 'updatePost'])->name('campaigns.update.post');
    Route::delete('/campaigns/delete/{id}', [CampaignsController::class, 'destroy'])->name('campaigns.destroy');
    Route::get('/campaigns/search', [CampaignsController::class, 'search'])->name('campaigns.search');


    // add
    Route::post('/deliverables/create', [DeliverableController::class, 'create'])->name('deliverables.create');
    Route::post('/deliverables/delete', [DeliverableController::class, 'destroy'])->name('deliverables.destroy');
    Route::get('/deliverables/list', [DeliverableController::class, 'list'])->name('deliverables.list');
    Route::post('/deliverables/update', [DeliverableController::class, 'update'])->name('deliverables.update');
    Route::post('/deliverables/update-launch-date', [DeliverableController::class, 'updateLaunchDate'])->name('deliverables.update-launch-date');
    Route::get('/campaigns-users/creators', [CampaignUserController::class, 'getCreators'])->name('campaigns_users.creators');

    Route::post('/campaigns-users/assign-user/{userId}', [CampaignUserController::class, 'assignUser'])->name('campaigns_users.assign-user');

    Route::get('/deliverables/creators', [DeliverableController::class, 'getCreators'])->name('deliverables.creators');
    Route::post('/deliverables/assign-creator', [DeliverableController::class, 'assignCreator'])->name('deliverables.assign-creator');
    Route::get('/deliverables/{id}/assigned-creators', [DeliverableController::class, 'getAssignedCreators'])->name('deliverables.assigned-creators');
    Route::post('/deliverables/unassign-creator', [DeliverableController::class, 'unassignCreator'])->name('deliverables.unassign-creator');
    Route::get('/deliverables/upcoming/{campaignId}', [DeliverableController::class, 'getUpcomingDeliverables']);
    Route::post('/deliverables/change-status', [DeliverableController::class, 'changeDeliverableStatus'])->name('deliverables.change-status');
    // Deliverable Guidelines
    Route::prefix('deliverables-guidelines')->group(function () {
        Route::get('{deliverable}/guidelines', [DeliverableGuidelinesController::class, 'getGuidelines']);
        Route::get('/guidelines/{id}', [DeliverableGuidelinesController::class, 'getGuideline']);
        Route::post('/store', [DeliverableGuidelinesController::class, 'store']);
        Route::post('/update/{id}', [DeliverableGuidelinesController::class, 'update']);
        Route::delete('/{id}', [DeliverableGuidelinesController::class, 'destroy']);
    });

    // Deliverable Budgets

    Route::prefix('deliverable-budgets')->group(function () {
        Route::get('{deliverable}/get-budgets', [DeliverableBudgetsController::class, 'getBudgets']);
        Route::get('{budgetId}/get-budget', [DeliverableBudgetsController::class, 'getBudget']);
        Route::post('/store', [DeliverableBudgetsController::class, 'store']);
        Route::delete('/{id}', [DeliverableBudgetsController::class, 'destroy']);
        Route::put('/{id}/edit', [DeliverableBudgetsController::class, 'editBudget']);
        Route::get('/campaigns/{campaign}/all-deliverable-budgets', [DeliverableBudgetsController::class, 'getAllDeliverableBudgets']);

    });

    Route::prefix('favorites-creators')->group(function () {
        Route::post('{creatorId}/favorite', [CampaignCreatorFavoriteController::class, 'toggle'])->name('favorites-creators.toggle');
        Route::get('{creatorId}/get-favorites', [CampaignCreatorFavoriteController::class, 'getFavorites'])->name('favorites-creators.index');
        Route::delete('delete/{creatorId}', [CampaignCreatorFavoriteController::class, 'delete'])->name('favorites-creators.delete');
    });

    Route::get('/saved-creators', [CampaignCreatorFavoriteController::class, 'index'])->name('saved_creators.index');
    Route::get('/saved-creators/search', [CampaignCreatorFavoriteController::class, 'search'])->name('saved-creators.search');

    // layout
    Route::get('/layouts/without-menu', [WithoutMenu::class, 'index'])->name('layouts-without-menu');
    Route::get('/layouts/without-navbar', [WithoutNavbar::class, 'index'])->name('layouts-without-navbar');
    Route::get('/layouts/fluid', [Fluid::class, 'index'])->name('layouts-fluid');
    Route::get('/layouts/container', [Container::class, 'index'])->name('layouts-container');
    Route::get('/layouts/blank', [Blank::class, 'index'])->name('layouts-blank');

    // pages
    Route::get('/pages/account-setting', [AccountSettingsAccount::class, 'index'])->name('pages-account-settings-account');
    Route::put('/profile/update', [AccountSettingsAccount::class, 'update'])->name('profile.update');
    Route::put('/password/change', [AccountSettingsAccount::class, 'changePassword'])->name('password.change');
    Route::delete('/account/delete', [AccountSettingsAccount::class, 'deleteAccount'])->name('account.delete');

    Route::get('/pages/account-settings-notifications', [AccountSettingsNotifications::class, 'index'])->name('pages-account-settings-notifications');
    Route::get('/pages/account-settings-connections', [AccountSettingsConnections::class, 'index'])->name('pages-account-settings-connections');
    Route::get('/pages/misc-error', [MiscError::class, 'index'])->name('pages-misc-error');
    Route::get('/pages/misc-under-maintenance', [MiscUnderMaintenance::class, 'index'])->name('pages-misc-under-maintenance');

    Route::prefix('chat')->group(function () {
        Route::get('/', [ChatController::class, 'index'])
            ->middleware(['auth:web,campaigns_users'])  // Use existing auth middleware
            ->name('chat.index');
        
        Route::middleware(['auth:web,campaigns_users'])->group(function () {
            Route::post('/create-room', [ChatController::class, 'createRoom'])->name('chat.create-room');
            Route::post('/{room}/messages', [ChatController::class, 'sendMessage'])->name('chat.send');
            Route::get('/{room}/messages', [ChatController::class, 'getMessages'])->name('chat.messages');
            Route::post('/{room}/mark-read', [ChatController::class, 'markMessagesAsRead'])->name('chat.mark-read');
        });
    });

    Route::post('/pusher/auth', [PusherController::class, 'authenticate'])->middleware(['web', 'auth'])->name('pusher.auth');
    Route::post('/creator/get-admin-chat', [ChatController::class, 'getAdminChat'])->name('creator.get-admin-chat');

    // cards
    Route::get('/cards/basic', [CardBasic::class, 'index'])->name('cards-basic');

    // User Interface
    Route::get('/ui/accordion', [Accordion::class, 'index'])->name('ui-accordion');
    Route::get('/ui/alerts', [Alerts::class, 'index'])->name('ui-alerts');
    Route::get('/ui/badges', [Badges::class, 'index'])->name('ui-badges');
    Route::get('/ui/buttons', [Buttons::class, 'index'])->name('ui-buttons');
    Route::get('/ui/carousel', [Carousel::class, 'index'])->name('ui-carousel');
    Route::get('/ui/collapse', [Collapse::class, 'index'])->name('ui-collapse');
    Route::get('/ui/dropdowns', [Dropdowns::class, 'index'])->name('ui-dropdowns');
    Route::get('/ui/footer', [Footer::class, 'index'])->name('ui-footer');
    Route::get('/ui/list-groups', [ListGroups::class, 'index'])->name('ui-list-groups');
    Route::get('/ui/modals', [Modals::class, 'index'])->name('ui-modals');
    Route::get('/ui/navbar', [Navbar::class, 'index'])->name('ui-navbar');
    Route::get('/ui/offcanvas', [Offcanvas::class, 'index'])->name('ui-offcanvas');
    Route::get('/ui/pagination-breadcrumbs', [PaginationBreadcrumbs::class, 'index'])->name('ui-pagination-breadcrumbs');
    Route::get('/ui/progress', [Progress::class, 'index'])->name('ui-progress');
    Route::get('/ui/spinners', [Spinners::class, 'index'])->name('ui-spinners');
    Route::get('/ui/tabs-pills', [TabsPills::class, 'index'])->name('ui-tabs-pills');
    Route::get('/ui/toasts', [Toasts::class, 'index'])->name('ui-toasts');
    Route::get('/ui/tooltips-popovers', [TooltipsPopovers::class, 'index'])->name('ui-tooltips-popovers');
    Route::get('/ui/typography', [Typography::class, 'index'])->name('ui-typography');

    // extended ui
    Route::get('/extended/ui-perfect-scrollbar', [PerfectScrollbar::class, 'index'])->name('extended-ui-perfect-scrollbar');
    Route::get('/extended/ui-text-divider', [TextDivider::class, 'index'])->name('extended-ui-text-divider');

    // icons
    Route::get('/icons/icons-mdi', [MdiIcons::class, 'index'])->name('icons-mdi');

    // form elements
    Route::get('/forms/basic-inputs', [BasicInput::class, 'index'])->name('forms-basic-inputs');
    Route::get('/forms/input-groups', [InputGroups::class, 'index'])->name('forms-input-groups');

    // form layouts
    Route::get('/form/layouts-vertical', [VerticalForm::class, 'index'])->name('form-layouts-vertical');
    Route::get('/form/layouts-horizontal', [HorizontalForm::class, 'index'])->name('form-layouts-horizontal');

    // tables
    Route::get('/tables/basic', [TablesBasic::class, 'index'])->name('tables-basic');

    Route::post('/logout', function (Request $request) {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        session()->forget('main_user');
        return redirect('/');
    })->name('logout');
});

// Creator routes with proper guard
Route::prefix('creator')->group(function () {
    // Guest routes
    Route::middleware('guest:campaigns_users')->group(function () {
        Route::get('/login', [CreatorAuth::class, 'showLogin'])->name('creator.login');
        Route::post('/login', [CreatorAuth::class, 'login'])->name('creator.login.submit');
    });

    // Protected creator routes
    Route::middleware('auth:campaigns_users')->group(function () {
        Route::get('/dashboard', [CampaignUserController::class, 'dashboard'])->name('creator.dashboard');
        Route::get('/deliverables', [CampaignUserController::class, 'creatorDeliverables'])->name('creator.deliverables');
        Route::post('/render-filtered-deliverables', [CampaignUserController::class, 'renderFilteredDeliverables'])->name('creator.render-filtered-deliverables');
        
        Route::post('/logout', [CreatorAuth::class, 'logout'])->name('creator.logout');
        
        // Creator Users Routes
        Route::get('/users', [CampaignUserController::class, 'showUsers'])->name('creator.users.index');
        Route::get('/users/add', [CampaignUserController::class, 'addCreatorUser'])->name('creator.users.add');
        Route::post('/users/store', [CampaignUserController::class, 'storeCreatorUser'])->name('creator.users.store');
        // Creator Chat routes
        Route::prefix('chat')->group(function () {
            Route::get('/', [ChatController::class, 'creatorChat'])->name('creator.chat');
            Route::get('/{room}/messages', [ChatController::class, 'getMessages']);
            Route::post('/{room}/messages', [ChatController::class, 'sendCreatorMessage']);
            Route::post('/{room}/mark-read', [ChatController::class, 'markMessagesAsRead']);
        });
    });
});

// add for notification
// Add these routes for the notification system
Route::get('/chat/rooms', [ChatController::class, 'getChatRoomsWithUnreadCount'])->middleware('auth:web');
Route::get('/creator/chat/room', [ChatController::class, 'getCreatorChatRoom'])->middleware('auth:campaigns_users');
Route::post('/creator/filter-deliverables', [DeliverableController::class, 'filterDeliverables'])->name('creator.filter-deliverables');

// Admin content approval routes
Route::prefix('content-approvals')->group(function () {

    Route::middleware('auth:web')->group(function () {
        Route::get('/deliverable/{deliverableId}', [ContentSubmissionController::class, 'adminIndex'])->name('content.approvals');
        Route::get('/view/{submissionId}', [ContentSubmissionController::class, 'getSubmissionDetails'])->name('content.view');
        Route::post('/content/update-status/{submissionId}', [ContentSubmissionController::class, 'contentUpdateStatus'])->name('content.update-status');
    });
});

Route::get('/deliverables/details/{id}', [CampaignUserController::class, 'getDeliverableDetails'])->name('deliverables.details');
Route::post('/creator/submit-content', [ContentSubmissionController::class, 'submitContent'])->name('creator.submit-content');

// Notification routes that work for both user types
Route::middleware(['auth:web,campaigns_users'])->group(function () {
    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::get('/notifications/unread-count', [NotificationController::class, 'getUnreadCount'])->name('notifications.unread-count');
    Route::post('/notifications/{id}/mark-as-read', [NotificationController::class, 'markAsRead'])->name('notifications.mark-as-read');
    Route::post('/notifications/mark-all-as-read', [NotificationController::class, 'markAllAsRead'])->name('notifications.mark-all-as-read');
    Route::post('/notifications/send', [NotificationController::class, 'sendNotification'])->name('notifications.send');
});

// Creator-specific routes
Route::middleware(['auth:campaigns_users'])->prefix('creator')->group(function () {
    Route::post('/notify-admin-content-submission', [ContentSubmissionController::class, 'notifyAdminContentSubmission'])->name('creator.notify-admin-content-submission');
});

Route::get('/notifications/unread', [NotificationController::class, 'getUnreadNotifications']);

Route::post('/add-creator-to-campaign', [CampaignCreatorFavoriteController::class, 'addCreatorToCampaign'])->name('add.creator.to.campaign');

Route::get('/get-creator-campaign-relationships', [CampaignCreatorFavoriteController::class, 'getRelationships'])->name('get.creator.campaign.relationships');

Route::get('/get-deliverable-events', [DeliverableController::class, 'getDeliverableEvents'])->name('get.deliverable.events');
Route::middleware('auth')->group(function () {
    Route::get('/', [Analytics::class, 'index'])->name('dashboard');
    Route::get('/dashboard', [Analytics::class, 'index'])->name('dashboard-analytics');

    Route::prefix('calendar')->group(function () {
        Route::get('/events', [Analytics::class, 'getCalendarEvents'])->name('calendar.events');
        Route::get('/events/{campaign}', [Analytics::class, 'getCampaignEvents'])->name('calendar.campaign-events');
        Route::post('/filter', [Analytics::class, 'filterCalendarEvents'])->name('calendar.filter');
    });

});

Route::get('/chat/{roomId}/creator-details', [ChatController::class, 'getCreatorDetails']);

Route::middleware('auth')->prefix('settings')->name('settings.')->group(function () {
    Route::get('/', [SettingsController::class, 'index'])->name('index');
    Route::post('/update-partner-password', [SettingsController::class, 'updatePartnerPassword'])->name('update-partner-password');
    Route::patch('/update-partner-access', [SettingsController::class, 'updatePartnerAccess'])->name('update-partner-access');
});