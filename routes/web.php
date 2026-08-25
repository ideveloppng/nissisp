<?php

use App\Http\Controllers\DocumentController;
use App\Http\Controllers\GroupController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\ChatController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\NotificationController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;

// --- HOSTINGER NO-SSH DATABASE UPGRADER & CACHE CLEARER ---
Route::get('/system-upgrade', function () {
    try {
        // 1. Force Hostinger to clear cache and read your current .env file
        \Illuminate\Support\Facades\Artisan::call('optimize:clear');

        DB::statement('ALTER TABLE users MODIFY phone VARCHAR(255) NULL;');

        if (!Schema::hasColumn('documents', 'description')) {
            DB::statement('ALTER TABLE documents ADD COLUMN description TEXT NULL AFTER title;');
        }
        
        if (!Schema::hasTable('group_messages')) {
            Schema::create('group_messages', function (Blueprint $table) {
                $table->id();
                $table->foreignId('sender_id')->constrained('users')->onDelete('cascade');
                $table->text('content');
                $table->timestamp('expires_at')->nullable();
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('notifications')) {
            Schema::create('notifications', function (Blueprint $table) {
                $table->uuid('id')->primary();
                $table->string('type');
                $table->morphs('notifiable');
                $table->text('data');
                $table->timestamp('read_at')->nullable();
                $table->timestamps();
            });
        }

        $faGroup = \App\Models\Group::firstOrCreate(['name' => 'Foreign Attache']);
        \App\Models\User::where('group_id', $faGroup->id)->update(['role' => 'foreign_attache']);

        $saGroup = \App\Models\Group::firstOrCreate(['name' => 'SA-CGIS']);
        \App\Models\User::firstOrCreate(['email' => 'sacgis@nis.gov.ng'],[
                'name' => 'SA-CGIS (Foreign Desk)',
                'service_number' => 'NIS-SA-001',
                'role' => 'sa_cgis',
                'group_id' => $saGroup->id,
                'password' => \Illuminate\Support\Facades\Hash::make('password'),
                'is_active' => true,
            ]
        );

        $hmiGroup = \App\Models\Group::firstOrCreate(['name' => 'Ministry of Interior']);
        \App\Models\User::firstOrCreate(['email' => 'hmi@nis.gov.ng'],[
                'name' => 'Honourable Minister of Interior',
                'service_number' => 'NIS-HMI-001',
                'role' => 'hmi',
                'group_id' => $hmiGroup->id,
                'password' => \Illuminate\Support\Facades\Hash::make('password'),
                'is_active' => true,
            ]
        );

        return '<h1>System Upgrade & Cache Clear Successful!</h1><p>Your .env settings are now active. Return to your dashboard.</p>';
    } catch (\Exception $e) {
        return '<h1>Error:</h1><p>' . $e->getMessage() . '</p>';
    }
});

Route::get('/', function () {
    return auth()->check() ? redirect()->route('dashboard') : redirect()->route('login');
});

Route::middleware(['signed'])->group(function () {
    Route::get('/share/view/{id}',[DocumentController::class, 'sharedPage'])->name('share.page');
    Route::get('/share/file/{id}',[DocumentController::class, 'sharedStream'])->name('share.stream');
});

Route::middleware(['auth', 'verified'])->group(function () {
    
    Route::get('/dashboard',[DocumentController::class, 'index'])->name('dashboard');
    Route::get('/repository',[DocumentController::class, 'repository'])->name('repository');
    Route::get('/viewer/{id}',[DocumentController::class, 'viewPage'])->name('secure.view');
    Route::get('/document-file/{id}',[DocumentController::class, 'streamDocument'])->name('document.file');
    Route::get('/api/check-updates',[DocumentController::class, 'checkNewDocuments'])->name('check.updates');

    Route::get('/notifications',[NotificationController::class, 'index'])->name('notifications.index');
    Route::get('/notifications/{id}/read',[NotificationController::class, 'markAsRead'])->name('notifications.read');
    Route::post('/notifications/read-all',[NotificationController::class, 'markAllAsRead'])->name('notifications.read_all');

    Route::middleware(['role:cg,dcg,pso,nsa,hmi,comptroller,sa_cgis,foreign_attache'])->group(function () {
        Route::get('/command-chat',[ChatController::class, 'index'])->name('chat.index');
        Route::get('/command-chat/group',[ChatController::class, 'groupChat'])->name('chat.group');
        Route::post('/command-chat/group/send',[ChatController::class, 'sendGroup'])->name('chat.group.send');
        Route::get('/api/command-chat/group/poll', [ChatController::class, 'pollGroup'])->name('chat.group.poll');
        Route::get('/command-chat/{id}',[ChatController::class, 'show'])->name('chat.show');
        Route::post('/command-chat/send',[ChatController::class, 'send'])->name('chat.send');
        Route::post('/command-chat/broadcast',[ChatController::class, 'broadcast'])->name('chat.broadcast');
        Route::get('/api/command-chat/poll/{id}',[ChatController::class, 'poll'])->name('chat.poll');
    });

    Route::middleware(['role:super_admin,admin,cg,dcg,pso,nsa,hmi,sa_cgis,foreign_attache'])->group(function () {
        Route::post('/upload', [DocumentController::class, 'store'])->name('upload');
        Route::post('/document/{id}/share',[DocumentController::class, 'share'])->name('document.share');
    });

    Route::middleware(['role:super_admin'])->group(function () {
        Route::delete('/document/{id}',[DocumentController::class, 'destroy'])->name('document.delete');
        Route::get('/super/members',[AdminController::class, 'index'])->name('super.members');
        Route::post('/super/create-member',[AdminController::class, 'createMember'])->name('super.create_member');
        Route::delete('/super/members/{id}',[AdminController::class, 'deleteUser'])->name('super.delete_member');
        Route::get('/super/admins',[AdminController::class, 'manageAdmins'])->name('super.admins');
        Route::post('/super/create-admin',[AdminController::class, 'createAdmin'])->name('super.create_admin');
        Route::delete('/super/admins/{id}',[AdminController::class, 'deleteUser'])->name('super.delete_user');
        Route::get('/super/groups',[GroupController::class, 'index'])->name('super.groups');
        Route::post('/super/groups', [GroupController::class, 'store'])->name('groups.store');
        Route::delete('/super/groups/{id}',[GroupController::class, 'destroy'])->name('groups.delete');
    });

    Route::get('/profile/security',[ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile/password',[ProfileController::class, 'updatePassword'])->name('profile.password.update');
});

Route::get('/debug-mail', function () {
    try {
        Mail::raw('Test email from NIS Portal.', function ($msg) {
            $msg->to(auth()->user()->email)->subject('Connection Test');
        });
        return 'Email Sent';
    } catch (\Exception $e) {
        return 'Error: ' . $e->getMessage();
    }
});

require __DIR__.'/auth.php';