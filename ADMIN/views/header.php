<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Dashboard</title>
  <link rel="stylesheet" href="admin.css">
</head>
<body>

  <header class="header">
    <div class="inner">
      <p class="tag">ADMIN PANEL</p>
      <h1>Welcome back, Admin</h1>
      <p>Manage properties, check visit requests and see your renters.</p>
    </div>
  </header>

  <nav class="topnav">
    <div class="inner">
      <button id="tab-dashboard" onclick="showSection('dashboard')">Dashboard</button>
      <button id="tab-properties" onclick="showSection('properties')">Properties</button>
      <button id="tab-add" onclick="newProperty()">Add Property</button>
      <button id="tab-appointments" onclick="showSection('appointments')">Appointments</button>
      <button id="tab-users" onclick="showSection('users')">Users</button>
      <button class="logout" onclick="logout()">Logout</button>
    </div>
  </nav>

  <main class="container">
