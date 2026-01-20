<!--
  PROJECT: Pesantren CMS
  AUTHOR: Muhammad Iqbal (dibaliqaja)
  GITHUB: https://github.com/dibaliqaja/pesantren-cms
  TWITTER: https://twitter.com/dibaliqaja
  FACEBOOK: https://facebook.com/dibaliqaja
  LINKEDIN: https://linkedin.com/in/dibaliqaja
  EMAIL: dibaliqaja@gmail.com
-->

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta content="width=device-width, initial-scale=1, maximum-scale=1, shrink-to-fit=no" name="viewport">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title_page')</title>

    <!-- Favicon -->
    <link rel="favicon icon" href="{{ asset('assets/img/ponpes.ico') }}" type="image/x-icon">

    <!-- General CSS Files -->
    <link rel="stylesheet" href="{{ asset('assets/modules/bootstrap/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/modules/fontawesome/css/all.min.css') }}">

    <!-- CSS Libraries -->
    <link rel="stylesheet" href="{{ asset('assets/modules/select2/dist/css/select2.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/modules/datatables/datatables.min.css') }}">
    <link rel="stylesheet"
        href="{{ asset('assets/modules/datatables/DataTables-1.10.16/css/dataTables.bootstrap4.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/modules/datatables/Select-1.2.4/css/select.bootstrap4.min.css') }}">

    <!-- Template CSS -->
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/components.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/ponpes-style.css') }}">
    <link href="https://cdn.jsdelivr.net/npm/select2@4.0.13/dist/css/select2.min.css" rel="stylesheet" />

    <!-- CSS Custom -->
    <style>
        #cash-table tbody tr td {
            text-align: center
        }

            .main-sidebar {
            max-height: 100vh;
            overflow-y: auto;
            scrollbar-width: thin;
            width: 250px; /* Atur lebar sidebar */
            position: fixed;
            left: 0;
            top: 0;
            bottom: 0;
            background-color: #ffffff;
            transition: transform 0.3s ease-in-out;
        }
    
        .main-content {
            transition: margin-left 0.3s ease-in-out;
            margin-left: 250px; /* Menyesuaikan dengan sidebar */
        }
    
        /* Saat sidebar disembunyikan */
        .main-sidebar.hide-sidebar {
            transform: translateX(-100%);
        }
        
        .main-content.shifted {
            margin-left: 0;
        }

        /* Untuk layar kecil */
        @media (max-width: 768px) {
            .main-sidebar {
                transform: translateX(-100%);
            }
        
            .main-content {
                margin-left: 0;
            }
        
            .main-sidebar.show-sidebar {
                transform: translateX(0);
            }
        }



    </style>
</head>

<body>
    <div id="app">
        <div class="main-wrapper main-wrapper-1">
            <div class="navbar-bg"></div>
            <nav class="navbar navbar-expand-lg main-navbar">
                <form class="form-inline mr-auto">
                    <ul class="navbar-nav mr-3">
                        <li><a href="#" data-toggle="sidebar" class="nav-link nav-link-lg"><i
                                    class="fas fa-bars"></i></a></li>
                    </ul>
                </form>
                <ul class="navbar-nav navbar-right">
                    <li class="dropdown">
                        <a href="#" data-toggle="dropdown"
                            class="nav-link dropdown-toggle nav-link-lg nav-link-user">
                            @if (Auth::user()->santri_id == null || Auth::user()->santris->photo == null)
                                <img alt="image" src="{{ asset('assets/img/avatar/avatar-1.png') }}"
                                    class="rounded-circle mr-1">
                            @else
                                <img alt="image" src="{{ asset('storage/photo/' . Auth::user()->santris->photo) }}"
                                    class="rounded-circle mr-1"
                                    style="position: relative;width: 30px;height: 30px;overflow: hidden;">
                            @endif
                            <div class="d-sm-none d-lg-inline-block">{{ Auth::user()->santris->name }}</div>
                        </a>
                        <div class="dropdown-menu dropdown-menu-right">
                            <a href="{{ route('santri.show', Auth::user()->santris->id) }}"
                                class="dropdown-item has-icon">
                                <i class="fas fa-user"></i> Profil
                            </a>

                            <div class="dropdown-divider"></div>

                            <a class="dropdown-item has-icon text-danger" href="{{ route('logout') }}#"
                                onclick="event.preventDefault();
                                                document.getElementById('logout-form').submit();">
                                <i class="fas fa-sign-out-alt"></i> {{ __('Logout') }}
                            </a>

                            <form id="logout-form" action="{{ route('logout') }}#" method="POST" class="d-none">
                                @csrf
                            </form>
                        </div>
                    </li>
                </ul>
            </nav>

            @include('layouts.sidebar')

            <!-- Main Content -->
            <div class="main-content">
                <section class="section">
                    <div class="section-header">
                        <h1>@yield('title_page')</h1>
                    </div>

                    <div class="section-body">
                        <div class="card">
                            <div class="p-3">
                                @yield('content')
                            </div>
                        </div>
                    </div>
                </section>
            </div>
            <!-- End Main Content -->

            @include('layouts.footer')
            <script>
                 document.addEventListener("DOMContentLoaded", function () {
                    const toggleSidebar = document.querySelector("[data-toggle='sidebar']");
                    const sidebar = document.querySelector(".main-sidebar");
                    const mainContent = document.querySelector(".main-content");
            
                    toggleSidebar.addEventListener("click", function (e) {
                        e.preventDefault();
                        sidebar.classList.toggle("show-sidebar");
                        mainContent.classList.toggle("shifted");
                    });
                });
            </script>
            <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
            <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
            <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.5.29/jspdf.plugin.autotable.min.js"></script>

