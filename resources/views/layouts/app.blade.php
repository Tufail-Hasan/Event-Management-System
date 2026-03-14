<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Event Management System</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

/* Reset */
body{
    margin:0;
    font-family:Arial;
}

/* Navbar */
.navbar{
    height:60px;
    background:#0d6efd;
    color:white;
    display:flex;
    align-items:center;
    padding-left:20px;
}

/* Main layout */
.main{
    display:flex;
}

/* Sidebar */
.sidebar{
    width:220px;
    min-height:calc(100vh - 60px);
    background:#343a40;
}

.sidebar a{
    display:block;
    color:white;
    padding:12px 20px;
    text-decoration:none;
}

.sidebar a:hover{
    background:#495057;
}

/* Content */
.content{
    flex:1;
    padding:25px;
    background:#f5f6fa;
}

/* Footer */
.footer{
    background:#198754;
    color:white;
    text-align:center;
    padding:10px;
}

</style>

</head>
<body>

<!-- Navbar -->
<div class="navbar">
<h4>Event Management System</h4>
</div>

<div class="main">

<!-- Sidebar -->
<div class="sidebar">

<a href="{{ route('events.index') }}">Events</a>
<a href="{{ route('ticketbookings.index') }}">TicketBooking</a>
<a href="{{ route('participants.index') }}">Participants</a>
<a href="{{ route('payments.index') }}">Payment</a>

</div>

<!-- Content -->
<div class="content">

@yield('content')

</div>

</div>

<!-- Footer -->
<div class="footer">
© 2026 Event Management System
</div>

</body>
</html>
