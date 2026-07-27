<?php
/**
 * CyberShield - Route Definitions
 * Format: $router->get('path', 'Controller@method');
 *         $router->post('path', 'Controller@method');
 *         $router->get('path', 'Controller@method', ['middleware']);
 */

// ─── Public Routes ────────────────────────────────────────────────────────────
$router->get('/',                          'HomeController@index');
$router->get('/about',                     'HomeController@about');
$router->post('/newsletter',               'HomeController@newsletter');
$router->post('/contact',                  'HomeController@contact');

// ─── Authentication ───────────────────────────────────────────────────────────
$router->get('/register',                  'AuthController@registerForm');
$router->post('/register',                 'AuthController@register');
$router->get('/login',                     'AuthController@loginForm');
$router->post('/login',                    'AuthController@login');
$router->get('/logout',                    'AuthController@logout');
$router->get('/forgot-password',           'AuthController@forgotForm');
$router->post('/forgot-password',          'AuthController@forgot');
$router->get('/reset-password/{token}',    'AuthController@resetForm');
$router->post('/reset-password',           'AuthController@reset');
$router->get('/verify-email/{token}',      'AuthController@verifyEmail');
$router->get('/resend-verification',       'AuthController@resendVerification');

// ─── User Dashboard ──────────────────────────────────────────────────────────
$router->get('/dashboard',                 'DashboardController@index',     ['auth']);
$router->get('/dashboard/activity',        'DashboardController@activity',  ['auth']);

// ─── Quiz Module ─────────────────────────────────────────────────────────────
$router->get('/quiz',                      'QuizController@categories',     ['auth']);
$router->get('/quiz/category/{slug}',      'QuizController@byCategory',     ['auth']);
$router->get('/quiz/{id}/start',           'QuizController@start',          ['auth']);
$router->post('/quiz/{id}/begin',          'QuizController@begin',          ['auth']);
$router->get('/quiz/take/{attemptId}',     'QuizController@take',           ['auth']);
$router->post('/quiz/answer',              'QuizController@saveAnswer',     ['auth']);
$router->post('/quiz/submit',              'QuizController@submit',         ['auth']);
$router->get('/quiz/review/{attemptId}',   'QuizController@review',         ['auth']);

// ─── Results ─────────────────────────────────────────────────────────────────
$router->get('/result/{resultId}',         'ResultController@show',         ['auth']);
$router->get('/results',                   'ResultController@history',      ['auth']);

// ─── Learning Module ─────────────────────────────────────────────────────────
$router->get('/learn',                     'LearningController@index',      ['auth']);
$router->get('/learn/tip/{id}',            'LearningController@tip',        ['auth']);
$router->get('/learn/article/{id}',        'LearningController@article',    ['auth']);
$router->get('/learn/video/{id}',          'LearningController@video',      ['auth']);
$router->get('/learn/bookmarks',           'LearningController@bookmarks',  ['auth']);
$router->post('/learn/bookmark',           'LearningController@bookmark',   ['auth']);
$router->post('/learn/like',               'LearningController@like',       ['auth']);
$router->get('/learn/search',              'LearningController@search',     ['auth']);

// ─── Leaderboard ─────────────────────────────────────────────────────────────
$router->get('/leaderboard',               'LeaderboardController@index',   ['auth']);

// ─── Profile ─────────────────────────────────────────────────────────────────
$router->get('/profile',                   'ProfileController@index',       ['auth']);
$router->get('/profile/{username}',        'ProfileController@view',        ['auth']);
$router->post('/profile/update',           'ProfileController@update',      ['auth']);
$router->post('/profile/avatar',           'ProfileController@updateAvatar',['auth']);
$router->get('/profile/settings',          'ProfileController@settings',    ['auth']);
$router->post('/profile/settings',         'ProfileController@saveSettings',['auth']);
$router->post('/profile/change-password',  'ProfileController@changePassword',['auth']);

// ─── Certificates ─────────────────────────────────────────────────────────────
$router->get('/certificate/{certId}',      'CertificateController@view',    ['auth']);
$router->get('/certificate/{certId}/download','CertificateController@download',['auth']);
$router->get('/verify/{certId}',           'CertificateController@verify');

// ─── Notifications ───────────────────────────────────────────────────────────
$router->get('/notifications',             'NotificationController@index',  ['auth']);
$router->post('/notifications/read',       'NotificationController@markRead',['auth']);
$router->post('/notifications/read-all',   'NotificationController@markAllRead',['auth']);

// ─── REST API ─────────────────────────────────────────────────────────────────
$router->post('/api/auth/login',           'ApiController@login');
$router->post('/api/auth/register',        'ApiController@register');
$router->get('/api/quiz/list',             'ApiController@quizList',        ['auth']);
$router->get('/api/quiz/{id}/questions',   'ApiController@quizQuestions',   ['auth']);
$router->get('/api/results',               'ApiController@results',         ['auth']);
$router->get('/api/leaderboard',           'ApiController@leaderboard',     ['auth']);
$router->get('/api/tips',                  'ApiController@tips',            ['auth']);
$router->get('/api/dashboard',             'ApiController@dashboard',       ['auth']);
$router->get('/api/notifications',         'ApiController@notifications',   ['auth']);

// ─── Admin Routes ─────────────────────────────────────────────────────────────
$router->get('/admin',                     'Admin\AdminDashboardController@index',  ['auth','admin']);
$router->get('/admin/users',               'Admin\UserController@index',            ['auth','admin']);
$router->get('/admin/users/create',        'Admin\UserController@create',           ['auth','admin']);
$router->post('/admin/users/store',        'Admin\UserController@store',            ['auth','admin']);
$router->get('/admin/users/{id}/edit',     'Admin\UserController@edit',             ['auth','admin']);
$router->post('/admin/users/{id}/update',  'Admin\UserController@update',           ['auth','admin']);
$router->post('/admin/users/{id}/delete',  'Admin\UserController@delete',           ['auth','admin']);
$router->post('/admin/users/{id}/toggle',  'Admin\UserController@toggle',           ['auth','admin']);

$router->get('/admin/questions',           'Admin\QuestionController@index',        ['auth','admin']);
$router->get('/admin/questions/create',    'Admin\QuestionController@create',       ['auth','admin']);
$router->post('/admin/questions/store',    'Admin\QuestionController@store',        ['auth','admin']);
$router->get('/admin/questions/{id}/edit', 'Admin\QuestionController@edit',         ['auth','admin']);
$router->post('/admin/questions/{id}/update','Admin\QuestionController@update',     ['auth','admin']);
$router->post('/admin/questions/{id}/delete','Admin\QuestionController@delete',     ['auth','admin']);
$router->post('/api/question/toggle/{id}',  'Admin\QuestionController@toggle',       ['auth','admin']);

$router->get('/admin/categories',          'Admin\CategoryController@index',        ['auth','admin']);
$router->post('/admin/categories/store',   'Admin\CategoryController@store',        ['auth','admin']);
$router->post('/admin/categories/{id}/update','Admin\CategoryController@update',    ['auth','admin']);
$router->post('/admin/categories/{id}/delete','Admin\CategoryController@delete',    ['auth','admin']);
$router->post('/api/category/toggle/{id}',  'Admin\CategoryController@toggle',       ['auth','admin']);

$router->get('/admin/quizzes',             'Admin\QuizManagerController@index',     ['auth','admin']);
$router->get('/admin/quizzes/create',      'Admin\QuizManagerController@create',    ['auth','admin']);
$router->post('/admin/quizzes/store',      'Admin\QuizManagerController@store',     ['auth','admin']);
$router->get('/admin/quizzes/{id}/edit',   'Admin\QuizManagerController@edit',      ['auth','admin']);
$router->post('/admin/quizzes/{id}/update','Admin\QuizManagerController@update',    ['auth','admin']);
$router->post('/admin/quizzes/{id}/delete','Admin\QuizManagerController@delete',    ['auth','admin']);
$router->post('/api/quiz/toggle/{id}',      'Admin\QuizManagerController@toggle',    ['auth','admin']);

$router->get('/admin/tips',                'Admin\TipController@index',             ['auth','admin']);
$router->get('/admin/tips/create',         'Admin\TipController@create',            ['auth','admin']);
$router->post('/admin/tips/store',         'Admin\TipController@store',             ['auth','admin']);
$router->get('/admin/tips/{id}/edit',      'Admin\TipController@edit',              ['auth','admin']);
$router->post('/admin/tips/{id}/update',   'Admin\TipController@update',            ['auth','admin']);
$router->post('/admin/tips/{id}/delete',   'Admin\TipController@delete',            ['auth','admin']);
$router->post('/api/tip/toggle/{id}',       'Admin\TipController@toggle',            ['auth','admin']);

$router->get('/admin/badges',              'Admin\BadgeController@index',           ['auth','admin']);
$router->post('/admin/badges/store',       'Admin\BadgeController@store',           ['auth','admin']);
$router->post('/admin/badges/{id}/update', 'Admin\BadgeController@update',          ['auth','admin']);
$router->post('/admin/badges/{id}/delete', 'Admin\BadgeController@delete',          ['auth','admin']);

$router->get('/admin/reports',             'Admin\ReportController@index',          ['auth','admin']);
$router->get('/admin/reports/export',      'Admin\ReportController@export',         ['auth','admin']);
$router->get('/admin/reports/backup',      'Admin\ReportController@backup',         ['auth','admin']);

$router->get('/admin/settings',            'Admin\AdminDashboardController@settings',['auth','admin']);
$router->post('/admin/settings',           'Admin\AdminDashboardController@saveSettings',['auth','admin']);
