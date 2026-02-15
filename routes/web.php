<?php
// routes/web.php
use App\Http\Controllers\{
    AboutController,
    AuthenticatedSessionController,
    ContactController,
    DashboardController,
    FaqController,
    HomeController,
    ProfileController,
    SettingController,
    ManagerController,
    ReportController,
    MemberController,
    TirageController,
};
use Illuminate\Support\Facades\Route;

// Routes publiques
Route::get('/', function () {
    if (auth()->check()) {
        if (auth()->user()->hasRole('admin')) {
            return redirect()->route('admin.dashboard');
        } elseif (auth()->user()->hasRole('gerant')) {
            return redirect()->route('gerant.dashboard');
        } elseif (auth()->user()->hasRole('member')) {
            return redirect()->route('member.dashboard');
        }
    }
    return view('welcome');
})->name('home');

// Routes publiques supplémentaires
Route::get('/about', [AboutController::class, 'index'])->name('about');
Route::get('/faq', [FaqController::class, 'index'])->name('faq');
Route::get('/contact', [ContactController::class, 'index'])->name('contact');

// Routes protégées
Route::middleware(['auth'])->group(function () {
    // Routes pour le tableau de bord
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Routes pour les membres
    Route::prefix('member')->name('member.')->middleware(['role:member'])->group(function () {
        Route::get('/dashboard', [App\Http\Controllers\Member\DashboardController::class, 'index'])->name('dashboard');

        // Routes pour les tontines
        Route::prefix('tontines')->name('tontines.')->group(function () {
            Route::get('/', [App\Http\Controllers\Member\TontineController::class, 'index'])->name('index');
            Route::get('/create', [App\Http\Controllers\Member\TontineController::class, 'create'])->name('create');
            Route::post('/', [App\Http\Controllers\Member\TontineController::class, 'store'])->name('store');
            Route::get('/{tontine}', [App\Http\Controllers\Member\TontineController::class, 'show'])->name('show');
            Route::get('/{tontine}/edit', [App\Http\Controllers\Member\TontineController::class, 'edit'])->name('edit');
            Route::put('/{tontine}', [App\Http\Controllers\Member\TontineController::class, 'update'])->name('update');
            Route::delete('/{tontine}', [App\Http\Controllers\Member\TontineController::class, 'destroy'])->name('destroy');
            Route::get('/{tontine}/payments', [App\Http\Controllers\Member\TontineController::class, 'payments'])->name('payments');
            Route::get('/{tontine}/members', [App\Http\Controllers\Member\TontineController::class, 'members'])->name('members');
            // Route pour demander l'adhésion à une tontine
            Route::post('/{tontine}/demander-adhesion', [App\Http\Controllers\TontineMemberController::class, 'demanderAdhesion'])->name('demanderAdhesion');
        });

        // Routes pour les paiements
        Route::prefix('paiements')->name('paiements.')->group(function () {
            Route::get('/', [\App\Http\Controllers\Member\PaiementController::class, 'index'])->name('index');
            Route::get('/create', [\App\Http\Controllers\Member\PaiementController::class, 'create'])->name('create');
            Route::get('/{paiement}', [\App\Http\Controllers\Member\PaiementController::class, 'show'])->name('show');
            Route::post('/', [\App\Http\Controllers\Member\PaiementController::class, 'store'])->name('store');
            Route::get('/{paiement}/edit', [\App\Http\Controllers\Member\PaiementController::class, 'edit'])->name('edit');
            Route::put('/{paiement}', [\App\Http\Controllers\Member\PaiementController::class, 'update'])->name('update');
            Route::delete('/{paiement}', [\App\Http\Controllers\Member\PaiementController::class, 'destroy'])->name('destroy');
        });

        // Routes pour les cotisations
        Route::prefix('contributions')->name('contributions.')->group(function () {
            Route::get('/', [\App\Http\Controllers\Member\ContributionController::class, 'index'])->name('index');
            Route::get('/{contribution}', [\App\Http\Controllers\Member\ContributionController::class, 'show'])->name('show');
        });

        // Routes pour les tours
        Route::get('/tours', [App\Http\Controllers\Member\TourController::class, 'index'])->name('tours.index');
        Route::get('/tours/{tour}', [App\Http\Controllers\Member\TourController::class, 'show'])->name('tours.show');

        // Routes pour les prêts
        Route::prefix('loans')->name('loans.')->group(function () {
            Route::get('/', [App\Http\Controllers\Member\LoanController::class, 'index'])->name('index');
            Route::get('/create', [App\Http\Controllers\Member\LoanController::class, 'create'])->name('create');
            Route::post('/', [App\Http\Controllers\Member\LoanController::class, 'store'])->name('store');
            Route::get('/{loan}', [App\Http\Controllers\Member\LoanController::class, 'show'])->name('show');
            Route::get('/{loan}/repayments', [App\Http\Controllers\Member\LoanController::class, 'repayments'])->name('repayments');
        });

        // Routes pour les messages
        // Route messages désactivée car le contrôleur n'existe pas

        // Routes pour les notifications
        // Route notifications désactivée car le contrôleur n'existe pas

        // Routes pour le profil
        Route::get('/profile', [App\Http\Controllers\Member\ProfileController::class, 'edit'])->name('profile.edit');
        Route::put('/profile', [App\Http\Controllers\Member\ProfileController::class, 'update'])->name('profile.update');
        Route::put('/profile/password', [App\Http\Controllers\Member\ProfileController::class, 'updatePassword'])->name('profile.password');
    });

    // Routes pour le gérant
    Route::prefix('gerant')->name('gerant.')->middleware(['role:gerant'])->group(function () {
        Route::get('/dashboard', [App\Http\Controllers\Gerant\DashboardController::class, 'index'])->name('dashboard');

        // Routes pour les tontines
        Route::prefix('tontines')->name('tontines.')->group(function () {
            Route::get('/', [App\Http\Controllers\Gerant\TontineController::class, 'index'])->name('index');
            Route::get('/create', [App\Http\Controllers\Gerant\TontineController::class, 'create'])->name('create');
            Route::post('/', [App\Http\Controllers\Gerant\TontineController::class, 'store'])->name('store');
            Route::get('/{tontine}', [App\Http\Controllers\Gerant\TontineController::class, 'show'])->name('show');
            Route::get('/{tontine}/edit', [App\Http\Controllers\Gerant\TontineController::class, 'edit'])->name('edit');
            Route::put('/{tontine}', [App\Http\Controllers\Gerant\TontineController::class, 'update'])->name('update');
            Route::delete('/{tontine}', [App\Http\Controllers\Gerant\TontineController::class, 'destroy'])->name('destroy');
            Route::get('/{tontine}/members', [App\Http\Controllers\Gerant\TontineController::class, 'membres'])->name('members');
            Route::get('/{tontine}/paiements', [App\Http\Controllers\Gerant\TontineController::class, 'paiements'])->name('paiements');
            Route::get('/{tontine}/rapports', [App\Http\Controllers\Gerant\TontineController::class, 'rapports'])->name('rapports');
            // Demandes d'adhésion à une tontine (côté gérant)
            Route::get('/{tontine}/demandes', [App\Http\Controllers\Gerant\MembreController::class, 'demandes'])->name('demandes');
            Route::post('/{tontine}/demandes/{user}/accepter', [App\Http\Controllers\Gerant\MembreController::class, 'accepter'])->name('demandes.accepter');
            Route::post('/{tontine}/demandes/{user}/refuser', [App\Http\Controllers\Gerant\MembreController::class, 'refuser'])->name('demandes.refuser');
        });

        // Routes pour les sessions
        Route::prefix('sessions')->name('sessions.')->group(function () {
            Route::get('/', [App\Http\Controllers\Gerant\SessionController::class, 'index'])->name('index');
            Route::get('/create', [App\Http\Controllers\Gerant\SessionController::class, 'create'])->name('create');
            Route::post('/', [App\Http\Controllers\Gerant\SessionController::class, 'store'])->name('store');
            Route::get('/{session}', [App\Http\Controllers\Gerant\SessionController::class, 'show'])->name('show');
            Route::get('/{session}/edit', [App\Http\Controllers\Gerant\SessionController::class, 'edit'])->name('edit');
            Route::put('/{session}', [App\Http\Controllers\Gerant\SessionController::class, 'update'])->name('update');
            Route::delete('/{session}', [App\Http\Controllers\Gerant\SessionController::class, 'destroy'])->name('destroy');
            Route::get('/{session}/members', [App\Http\Controllers\Gerant\SessionController::class, 'members'])->name('members');
            Route::get('/{session}/payments', [App\Http\Controllers\Gerant\SessionController::class, 'payments'])->name('payments');
            Route::get('/{session}/beneficiary', [App\Http\Controllers\Gerant\SessionController::class, 'beneficiary'])->name('beneficiary');
        });

        // Routes pour les paiements
        Route::prefix('paiements')->name('paiements.')->group(function () {
            Route::get('/', [App\Http\Controllers\Gerant\PaiementController::class, 'index'])->name('index');
            Route::get('/create', [App\Http\Controllers\Gerant\PaiementController::class, 'create'])->name('create');
            Route::post('/', [App\Http\Controllers\Gerant\PaiementController::class, 'store'])->name('store');
            Route::get('/{paiement}', [App\Http\Controllers\Gerant\PaiementController::class, 'show'])->name('show');
            Route::get('/{paiement}/edit', [App\Http\Controllers\Gerant\PaiementController::class, 'edit'])->name('edit');
            Route::put('/{paiement}', [App\Http\Controllers\Gerant\PaiementController::class, 'update'])->name('update');
            Route::delete('/{paiement}', [App\Http\Controllers\Gerant\PaiementController::class, 'destroy'])->name('destroy');
            Route::get('/overdue', [App\Http\Controllers\Gerant\PaiementController::class, 'overdue'])->name('overdue');
            Route::post('/{paiement}/valider', [App\Http\Controllers\Gerant\PaiementController::class, 'valider'])->name('valider');
            Route::post('/{paiement}/refuser', [App\Http\Controllers\Gerant\PaiementController::class, 'refuser'])->name('refuser');
        });

        // Routes pour les prêts
        Route::prefix('prets')->name('prets.')->group(function () {
            Route::get('/', [App\Http\Controllers\Gerant\PretController::class, 'index'])->name('index');
            Route::get('/create', [App\Http\Controllers\Gerant\PretController::class, 'create'])->name('create');
            Route::post('/', [App\Http\Controllers\Gerant\PretController::class, 'store'])->name('store');
            Route::get('/{pret}', [App\Http\Controllers\Gerant\PretController::class, 'show'])->name('show');
            Route::get('/{pret}/edit', [App\Http\Controllers\Gerant\PretController::class, 'edit'])->name('edit');
            Route::put('/{pret}', [App\Http\Controllers\Gerant\PretController::class, 'update'])->name('update');
            Route::delete('/{pret}', [App\Http\Controllers\Gerant\PretController::class, 'destroy'])->name('destroy');
            Route::get('/{pret}/remboursements', [App\Http\Controllers\Gerant\PretController::class, 'remboursements'])->name('remboursements');
            Route::post('/{pret}/remboursements', [App\Http\Controllers\Gerant\PretController::class, 'storeRemboursement'])->name('remboursements.store');
            Route::get('/en-cours', [App\Http\Controllers\Gerant\PretController::class, 'enCours'])->name('en-cours');
            Route::get('/termines', [App\Http\Controllers\Gerant\PretController::class, 'termines'])->name('termines');
            Route::get('/en-retard', [App\Http\Controllers\Gerant\PretController::class, 'enRetard'])->name('en-retard');
        });

        // Routes pour les rapports
        Route::prefix('reports')->name('reports.')->group(function () {
            Route::get('/', [App\Http\Controllers\Gerant\ReportController::class, 'index'])->name('index');
            Route::get('/financial', [App\Http\Controllers\Gerant\ReportController::class, 'financial'])->name('financial');
            Route::get('/members', [App\Http\Controllers\Gerant\ReportController::class, 'members'])->name('members');
            Route::get('/payments', [App\Http\Controllers\Gerant\ReportController::class, 'payments'])->name('payments');
            Route::get('/contributions', [App\Http\Controllers\Gerant\ReportController::class, 'contributions'])->name('contributions');
        });

        // Routes pour les membres
        Route::prefix('members')->name('members.')->group(function () {
            Route::get('/', [App\Http\Controllers\Gerant\MemberController::class, 'index'])->name('index');
            Route::get('/archived', [App\Http\Controllers\Gerant\MemberController::class, 'archived'])->name('archived');
            Route::get('/create', [App\Http\Controllers\Gerant\MemberController::class, 'create'])->name('create');
            Route::post('/', [App\Http\Controllers\Gerant\MemberController::class, 'store'])->name('store');
            Route::get('/{member}/edit', [App\Http\Controllers\Gerant\MemberController::class, 'edit'])->name('edit');
            Route::put('/{member}', [App\Http\Controllers\Gerant\MemberController::class, 'update'])->name('update');
            Route::delete('/{member}', [App\Http\Controllers\Gerant\MemberController::class, 'destroy'])->name('destroy');
            Route::put('/{member}/restore', [App\Http\Controllers\Gerant\MemberController::class, 'restore'])->name('restore');
            Route::delete('/{member}/force-delete', [App\Http\Controllers\Gerant\MemberController::class, 'forceDelete'])->name('force-delete');
        });

        // Routes pour les tours
        Route::prefix('tours')->name('tours.')->group(function () {
            Route::get('/', [App\Http\Controllers\Gerant\TourController::class, 'index'])->name('index');
            Route::get('/create', [App\Http\Controllers\Gerant\TourController::class, 'create'])->name('create');
            Route::post('/', [App\Http\Controllers\Gerant\TourController::class, 'store'])->name('store');
            Route::get('/{tour}', [App\Http\Controllers\Gerant\TourController::class, 'show'])->name('show');
            Route::get('/{tour}/edit', [App\Http\Controllers\Gerant\TourController::class, 'edit'])->name('edit');
            Route::put('/{tour}', [App\Http\Controllers\Gerant\TourController::class, 'update'])->name('update');
        });

        // Routes pour les tirages
        Route::post('/tours/{tour}/tirage', [\App\Http\Controllers\TirageController::class, 'tirer'])->name('tours.tirage');

        // Routes pour les cotisations
        Route::prefix('contributions')->name('contributions.')->group(function () {
            Route::get('/', [App\Http\Controllers\Gerant\ContributionController::class, 'index'])->name('index');
        });

        // Routes pour le profil
        Route::prefix('profile')->name('profile.')->group(function () {
            Route::get('/edit', [App\Http\Controllers\Gerant\ProfileController::class, 'edit'])->name('edit');
            Route::put('/update', [App\Http\Controllers\Gerant\ProfileController::class, 'update'])->name('update');
        });
    });

    // Routes pour le tableau de bord de l'admin
    Route::prefix('admin')->name('admin.')->middleware(['role:admin'])->group(function () {
        Route::get('/dashboard', [App\Http\Controllers\Admin\DashboardController::class, 'index'])->name('dashboard');

        // Routes pour les sessions
        Route::prefix('sessions')->name('sessions.')->group(function () {
            Route::get('/', [App\Http\Controllers\Admin\SessionController::class, 'index'])->name('index');
            Route::get('/create', [App\Http\Controllers\Admin\SessionController::class, 'create'])->name('create');
            Route::post('/', [App\Http\Controllers\Admin\SessionController::class, 'store'])->name('store');
            Route::get('/{session}', [App\Http\Controllers\Admin\SessionController::class, 'show'])->name('show');
            Route::post('/{session}/lancer',    [App\Http\Controllers\Admin\SessionController::class, 'lancer'])->name('sessions.lancer');
            Route::post('/{session}/suspendre', [App\Http\Controllers\Admin\SessionController::class, 'suspendre'])->name('sessions.suspendre');
            Route::post('/{session}/arreter',   [App\Http\Controllers\Admin\SessionController::class, 'arreter'])->name('sessions.arreter');
            Route::get('/{session}/edit', [App\Http\Controllers\Admin\SessionController::class, 'edit'])->name('edit');
            Route::put('/{session}', [App\Http\Controllers\Admin\SessionController::class, 'update'])->name('update');
            Route::delete('/{session}', [App\Http\Controllers\Admin\SessionController::class, 'destroy'])->name('destroy');
            Route::get('/{session}/members', [App\Http\Controllers\Admin\SessionController::class, 'members'])->name('members');
            Route::get('/{session}/payments', [App\Http\Controllers\Admin\SessionController::class, 'payments'])->name('payments');
            Route::get('/{session}/beneficiary', [App\Http\Controllers\Admin\SessionController::class, 'beneficiary'])->name('beneficiary');
        });

        // Routes pour les tontines
        Route::prefix('tontines')->name('tontines.')->group(function () {
            Route::get('/', [App\Http\Controllers\Admin\TontineController::class, 'index'])->name('index');
            Route::get('/create', [App\Http\Controllers\Admin\TontineController::class, 'create'])->name('create');
            Route::post('/', [App\Http\Controllers\Admin\TontineController::class, 'store'])->name('store');
            Route::get('/{tontine}', [App\Http\Controllers\Admin\TontineController::class, 'show'])->name('show');
            Route::get('/{tontine}/edit', [App\Http\Controllers\Admin\TontineController::class, 'edit'])->name('edit');
            Route::put('/{tontine}', [App\Http\Controllers\Admin\TontineController::class, 'update'])->name('update');
            Route::delete('/{tontine}', [App\Http\Controllers\Admin\TontineController::class, 'destroy'])->name('destroy');
            Route::get('/{tontine}/members', [App\Http\Controllers\Admin\TontineController::class, 'members'])->name('members');
            Route::get('/{tontine}/payments', [App\Http\Controllers\Admin\TontineController::class, 'payments'])->name('payments');
            Route::get('/{tontine}/reports', [App\Http\Controllers\Admin\TontineController::class, 'reports'])->name('reports');
        });

        // Gestion des gérants
        Route::middleware(['auth', 'role:admin'])->prefix('managers')->name('managers.')->group(function () {
            Route::get('/', [ManagerController::class, 'index'])->name('index');
            Route::get('/create', [ManagerController::class, 'create'])->name('create');
            Route::post('/', [ManagerController::class, 'store'])->name('store');
            Route::get('/{manager}', [ManagerController::class, 'show'])->name('show');
            Route::get('/{manager}/edit', [ManagerController::class, 'edit'])->name('edit');
            Route::put('/{manager}', [ManagerController::class, 'update'])->name('update');
            Route::delete('/{manager}', [ManagerController::class, 'destroy'])->name('destroy');
            Route::get('/{manager}/performance', [ManagerController::class, 'performance'])->name('performance');
            Route::get('/{manager}/assign', [ManagerController::class, 'assign'])->name('assign');
            Route::post('/{manager}/assign', [ManagerController::class, 'assignRole'])->name('assign.role');
            Route::get('/stats', [ManagerController::class, 'stats'])->name('stats');
        });

        // Gestion des membres
        Route::middleware(['auth', 'role:admin'])->prefix('members')->name('members.')->group(function () {
            Route::get('/', [MemberController::class, 'index'])->name('index');
            Route::get('/archived', [MemberController::class, 'archived'])->name('archived');
            Route::get('/create', [MemberController::class, 'create'])->name('create');
            Route::post('/', [MemberController::class, 'store'])->name('store');
            Route::get('/{member}', [MemberController::class, 'show'])->name('show');
            Route::get('/{member}/edit', [MemberController::class, 'edit'])->name('edit');
            Route::put('/{member}', [MemberController::class, 'update'])->name('update');
            Route::delete('/{member}', [MemberController::class, 'destroy'])->name('destroy');
            Route::get('/{member}/performance', [MemberController::class, 'performance'])->name('performance');
            Route::put('/{member}/restore', [MemberController::class, 'restore'])->name('restore');
            Route::delete('/{member}/force-delete', [MemberController::class, 'forceDelete'])->name('force-delete');
            Route::get('/stats', [MemberController::class, 'stats'])->name('stats');
        });

        // Gestion des tours
        Route::prefix('tours')->name('tours.')->group(function () {
            Route::get('/', [App\Http\Controllers\Admin\TourController::class, 'index'])->name('index');
            Route::get('/create', [App\Http\Controllers\Admin\TourController::class, 'create'])->name('create');
            Route::post('/', [App\Http\Controllers\Admin\TourController::class, 'store'])->name('store');
            Route::get('/{tour}', [App\Http\Controllers\Admin\TourController::class, 'show'])->name('show');
            Route::get('/{tour}/edit', [App\Http\Controllers\Admin\TourController::class, 'edit'])->name('edit');
            Route::put('/{tour}', [App\Http\Controllers\Admin\TourController::class, 'update'])->name('update');
            Route::delete('/{tour}', [App\Http\Controllers\Admin\TourController::class, 'destroy'])->name('destroy');
            Route::get('/calendar', [App\Http\Controllers\Admin\TourController::class, 'calendar'])->name('calendar');
        });

        // Gestion des paiements
        Route::middleware(['auth', 'role:admin'])->prefix('payments')->name('payments.')->group(function () {
            Route::get('/', [App\Http\Controllers\Admin\PaymentController::class, 'index'])->name('index');
            Route::get('/create', [App\Http\Controllers\Admin\PaymentController::class, 'create'])->name('create');
            Route::post('/', [App\Http\Controllers\Admin\PaymentController::class, 'store'])->name('store');
            Route::get('/{payment}', [App\Http\Controllers\Admin\PaymentController::class, 'show'])->name('show');
            Route::get('/{payment}/edit', [App\Http\Controllers\Admin\PaymentController::class, 'edit'])->name('edit');
            Route::put('/{payment}', [App\Http\Controllers\Admin\PaymentController::class, 'update'])->name('update');
            Route::delete('/{payment}', [App\Http\Controllers\Admin\PaymentController::class, 'destroy'])->name('destroy');
            Route::get('/overdue', [App\Http\Controllers\Admin\PaymentController::class, 'overdue'])->name('overdue');
        });

        // Gestion des cotisations
        Route::middleware(['auth', 'role:admin'])->prefix('contributions')->name('contributions.')->group(function () {
            Route::get('/', [App\Http\Controllers\Admin\ContributionController::class, 'index'])->name('index');
            Route::get('/create', [App\Http\Controllers\Admin\ContributionController::class, 'create'])->name('create');
            Route::post('/', [App\Http\Controllers\Admin\ContributionController::class, 'store'])->name('store');
            Route::get('/{contribution}', [App\Http\Controllers\Admin\ContributionController::class, 'show'])->name('show');
            Route::get('/{contribution}/edit', [App\Http\Controllers\Admin\ContributionController::class, 'edit'])->name('edit');
            Route::put('/{contribution}', [App\Http\Controllers\Admin\ContributionController::class, 'update'])->name('update');
            Route::delete('/{contribution}', [App\Http\Controllers\Admin\ContributionController::class, 'destroy'])->name('destroy');
            Route::get('/pending', [App\Http\Controllers\Admin\ContributionController::class, 'pending'])->name('pending');
        });

        // Routes pour les rapports
        Route::prefix('reports')->name('reports.')->group(function () {
            Route::get('/', [ReportController::class, 'index'])->name('index');
            Route::get('/financial', [ReportController::class, 'financial'])->name('financial');
            Route::get('/members', [ReportController::class, 'members'])->name('members');
            Route::get('/payments', [ReportController::class, 'payments'])->name('payments');
            Route::get('/contributions', [ReportController::class, 'contributions'])->name('contributions');
            Route::get('/transactions', [ReportController::class, 'transactions'])->name('transactions');
            Route::get('/loans', [ReportController::class, 'loans'])->name('loans');
        });

        // Profil admin
        Route::prefix('profile')->name('profile.')->group(function () {
            Route::get('/edit', [App\Http\Controllers\Admin\ProfileController::class, 'edit'])->name('edit');
            Route::put('/update', [App\Http\Controllers\Admin\ProfileController::class, 'update'])->name('update');
        });

        // Paramètres admin
        Route::prefix('settings')->name('settings.')->group(function () {
            Route::get('/', [SettingController::class, 'index'])->name('index');
            Route::get('/edit', [SettingController::class, 'edit'])->name('edit');
            Route::put('/update', [SettingController::class, 'update'])->name('update');
            Route::get('/notifications', [SettingController::class, 'notifications'])->name('notifications');
            Route::get('/backup', [SettingController::class, 'backup'])->name('backup');
        });

        // Routes pour les logs
        Route::prefix('logs')->name('logs.')->group(function () {
            Route::get('/', [App\Http\Controllers\Admin\LogController::class, 'index'])->name('index');
            Route::get('/activity', [App\Http\Controllers\Admin\LogController::class, 'activity'])->name('activity');
            Route::get('/error', [App\Http\Controllers\Admin\LogController::class, 'error'])->name('error');
            Route::get('/security', [App\Http\Controllers\Admin\LogController::class, 'security'])->name('security');
        });
    });

    // Routes pour les rapports
    Route::prefix('reports')->name('reports.')->group(function () {
        Route::get('/', [ReportController::class, 'index'])->name('index');
        Route::get('/financial', [ReportController::class, 'financial'])->name('financial');
        Route::get('/members', [ReportController::class, 'members'])->name('members');
        Route::get('/payments', [ReportController::class, 'payments'])->name('payments');
        Route::get('/contributions', [ReportController::class, 'contributions'])->name('contributions');
        Route::get('/transactions', [ReportController::class, 'transactions'])->name('transactions');
    });

    // Déconnexion
    Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');

    // Routes pour la gestion du profil
    Route::get('/profile', [App\Http\Controllers\ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [App\Http\Controllers\ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [App\Http\Controllers\ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Inclusion des routes d'authentification
require __DIR__ . '/auth.php';

// Routes pour le tableau de bord standard
Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [App\Http\Controllers\DashboardController::class, 'index'])->name('dashboard');
    // Autres routes standard...
});

// Route::middleware(['auth'])->group(function () {
//     Route::prefix('tours')->name('tours.')->group(function () {
//         Route::get('/', [TourController::class, 'index'])->name('index');
//         Route::get('/create', [TourController::class, 'create'])->name('create');
//         Route::post('/', [TourController::class, 'store'])->name('store');
//         Route::get('/{tour}/edit', [TourController::class, 'edit'])->name('edit');
//         Route::put('/{tour}', [TourController::class, 'update'])->name('update');
//         Route::delete('/{tour}', [TourController::class, 'destroy'])->name('destroy');

//         // Ajoutez cette nouvelle route pour le calendrier
//         Route::get('/calendar', [TourController::class, 'calendar'])->name('calendar');
//     });
// });

Route::middleware(['auth'])->group(function () {
    Route::get('/payments', [PaymentController::class, 'index'])->name('payments.index');
    Route::get('/payments/create', [PaymentController::class, 'create'])->name('payments.create');
    Route::post('/payments', [PaymentController::class, 'store'])->name('payments.store');
    Route::get('/payments/{payment}', [PaymentController::class, 'show'])->name('payments.show');
    Route::get('/payments/{payment}/edit', [PaymentController::class, 'edit'])->name('payments.edit');
    Route::put('/payments/{payment}', [PaymentController::class, 'update'])->name('payments.update');
    Route::delete('/payments/{payment}', [PaymentController::class, 'destroy'])->name('payments.destroy');
    Route::get('/payments/overdue', [PaymentController::class, 'overdue'])->name('payments.overdue');
});

Route::middleware(['auth'])->group(function () {
    Route::prefix('settings')->name('settings.')->group(function () {
        Route::get('/', [SettingController::class, 'index'])->name('index');
        Route::get('/notifications', [SettingController::class, 'notifications'])->name('notifications');
        Route::get('/backup', [SettingController::class, 'backup'])->name('backup');
        // ... autres routes de paramètres ...
    });
});

// Inclusion des routes d'authentification (Laravel Breeze/Fortify)
// require __DIR__ . '/auth.php'; // Routes pour les tours
// Route::resource('tours', TourController::class);
// Route::get('/tours/calendar', [TourController::class, 'calendar'])->name('tours.calendar');

Route::get('/gerant/tours/{tour}', [App\Http\Controllers\Gerant\TourController::class, 'show'])->name('gerant.tours.show');
