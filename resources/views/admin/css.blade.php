<meta charset="utf-8">
<meta http-equiv="X-UA-Compatible" content="IE=edge">

<title>{{ __('messages.admin_title') }}</title>

<meta name="description" content="">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="all,follow">

<!-- Bootstrap CSS -->
<link rel="stylesheet" href="admin/vendor/bootstrap/css/bootstrap.min.css">

<!-- Font Awesome CSS -->
<link rel="stylesheet" href="admin/vendor/font-awesome/css/font-awesome.min.css">

<!-- Custom Font Icons CSS -->
<link rel="stylesheet" href="admin/css/font.css">

<!-- Google fonts - Muli -->
<link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Muli:300,400,700">

<!-- Theme stylesheet -->
<link rel="stylesheet" href="admin/css/style.default.css" id="theme-stylesheet">

<!-- Custom stylesheet -->
<link rel="stylesheet" href="admin/css/custom.css">

<!-- Favicon -->
<link rel="shortcut icon" href="admin/img/favicon.ico">

<!-- Tweaks for older IEs -->
<!--[if lt IE 9]>
    <script src="https://oss.maxcdn.com/html5shiv/3.7.3/html5shiv.min.js"></script>
    <script src="https://oss.maxcdn.com/respond/1.4.2/respond.min.js"></script>
<![endif]-->

<style>
    @font-face {
        font-family: 'B Zar';
        src: url('/fonts/BZAR.woff2') format('woff2');
        font-weight: 400;
    }

    @font-face {
        font-family: 'B Zar';
        src: url('/fonts/BZARBOLD.woff2') format('woff2');
        font-weight: 700;
    }

    html[lang="fa"] body,
    html[lang="fa"] body * {
        font-family: 'B Zar', sans-serif !important;
    }

    .page-content {
    width: 100%;
    min-width: 0;
}

.page-content .page-header {
    width: 100%;
    display: block;
}

.page-content .page-header .container-fluid {
    width: 100%;
    max-width: 100%;
}

html[dir="rtl"] .navbar .dropdown-menu {
    right: auto;
    left: 0;
    min-width: 130px;
    text-align: right;
}

html[dir="rtl"] .navbar .list-inline-item.dropdown {
    position: relative;
}

html[dir="rtl"] .navbar .dropdown-menu {
    transform: none;
}

html[dir="rtl"] body {
    overflow-x: hidden;
}

/* Persian Admin Panel - RTL Layout */

html[dir="rtl"] body {
    direction: rtl;
    text-align: right;
    overflow-x: hidden;
}

/* Sidebar */
html[dir="rtl"] #sidebar {
    left: auto;
    right: 0;
    text-align: right;
}

html[dir="rtl"] #sidebar .sidebar-header {
    direction: rtl;
}

html[dir="rtl"] #sidebar ul li a {
    text-align: right;
}

html[dir="rtl"] #sidebar ul li a i {
    margin-left: 10px;
    margin-right: 0;
}

html[dir="rtl"] #sidebar ul ul {
    padding-right: 15px;
    padding-left: 0;
}

/* Main Content */
html[dir="rtl"] .page-content {
    direction: rtl;
    text-align: right;
}

/* Header */
html[dir="rtl"] .navbar,
html[dir="rtl"] .navbar .nav-item {
    direction: rtl;
}

html[dir="rtl"] .navbar .dropdown-menu {
    right: auto;
    left: 0;
    text-align: right;
}

html[dir="rtl"] .navbar .dropdown-toggle::after {
    margin-right: 5px;
    margin-left: 0;
}

/* Forms */
html[dir="rtl"] input,
html[dir="rtl"] textarea,
html[dir="rtl"] select {
    direction: rtl;
    text-align: right;
}

/* Tables */
html[dir="rtl"] table {
    direction: rtl;
    text-align: right;
}

/* Cards and Dashboard */
html[dir="rtl"] .statistic-block,
html[dir="rtl"] .block,
html[dir="rtl"] .user-block {
    direction: rtl;
    text-align: right;
}

/* Messages */
html[dir="rtl"] .message {
    direction: rtl;
    text-align: right;
}

html[dir="rtl"] .message .profile {
    margin-left: 15px;
    margin-right: 0;
}

/* Buttons */
html[dir="rtl"] .btn {
    direction: rtl;
}

/* Modals */
html[dir="rtl"] .modal-header,
html[dir="rtl"] .modal-body,
html[dir="rtl"] .modal-footer {
    direction: rtl;
    text-align: right;
}

/* Dropdown */
html[dir="rtl"] .dropdown-menu {
    text-align: right;
}

/* Prevent Horizontal Overflow */
html[dir="rtl"] .container-fluid,
html[dir="rtl"] .row {
    max-width: 100%;
}
</style>