<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Application de gestion de tontine">
    <meta name="author" content="Votre Nom">
    
    <title>À Propos - Gestion de Tontine</title>

    <!-- Favicon -->
    <link rel="shortcut icon" href="{{ asset('assets/images/gt_favicon.png') }}">
    
    <!-- Google Fonts -->
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Open+Sans:300,400,700">

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="{{ asset('assets/css/bootstrap.min.css') }}">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="{{ asset('assets/css/font-awesome.min.css') }}">

    <!-- Custom styles for our template -->
    <link rel="stylesheet" href="{{ asset('assets/css/bootstrap-theme.css') }}" media="screen">
    <link rel="stylesheet" href="{{ asset('assets/css/main.css') }}">

    <!-- HTML5 shim and Respond.js IE8 support of HTML5 elements and media queries -->
    <!--[if lt IE 9]>
    <script src="{{ asset('assets/js/html5shiv.js') }}"></script>
    <script src="{{ asset('assets/js/respond.min.js') }}"></script>
    <![endif]-->
</head>

<body>
    <!-- Fixed navbar -->
    <div class="navbar navbar-inverse navbar-fixed-top headroom">
        <div class="container">
            <div class="navbar-header">
                <!-- Button for smallest screens -->
                <button type="button" class="navbar-toggle" data-toggle="collapse" data-target=".navbar-collapse">
                    <span class="icon-bar"></span>
                    <span class="icon-bar"></span>
                    <span class="icon-bar"></span>
                </button>
                <a class="navbar-brand" href="{{ route('home') }}">
                    <img src="{{ asset('assets/images/logo2.jpeg') }}" alt="Logo Gestion de Tontine">
                </a>
            </div>
            <div class="navbar-collapse collapse">
                <ul class="nav navbar-nav pull-right">
                    <li><a href="{{ route('home') }}">Accueil</a></li>
                    <li class="active"><a href="{{ route('about') }}">À Propos</a></li>
                    <li><a href="{{ route('contact') }}">Contact</a></li>
                    <li><a class="btn" href="{{ route('login') }}">CONNEXION / INSCRIPTION</a></li>
                </ul>
            </div><!--/.nav-collapse -->
        </div>
    </div> 
    <!-- /.navbar -->

    <header id="head" class="secondary">
        <div class="container">
            <div class="row">
                <h1>À Propos de Nous</h1>
                <p>Découvrez notre application de gestion de tontine.</p>
            </div>
        </div>
    </header>

    <!-- container -->
    <div class="container">

        <ol class="breadcrumb">
            <li><a href="{{ route('home') }}">Accueil</a></li>
            <li class="active">À Propos</li>
        </ol>

        <div class="row">
            
            <!-- Article main content -->
            <article class="col-sm-8 maincontent">
                <header class="page-header">
                    <h1 class="page-title">À Propos de Notre Application</h1>
                </header>
                <h3>Qu'est-ce qu'une tontine ?</h3>
                <p><img src="{{ asset('assets/images/tontine.jpg') }}" alt="" class="img-rounded pull-right" width="300"> 
                    Une tontine est un système d'épargne et de crédit rotatif utilisé par des groupes de personnes pour mutualiser leurs ressources. Notre application simplifie la gestion des tontines en automatisant les processus et en offrant une transparence totale.
                </p>
                <h3>Nos Objectifs</h3>
                <p>
                    Nous nous engageons à fournir une plateforme intuitive et sécurisée pour gérer vos tontines. Que vous soyez un participant ou un administrateur, notre outil vous permet de suivre les contributions, les bénéficiaires, et les transactions en temps réel.
                </p>
                <h3>Pourquoi Choisir Notre Application ?</h3>
                <p>
                    Notre application est conçue pour être simple, rapide et efficace. Elle offre des fonctionnalités avancées telles que :
                    <ul>
                        <li>Gestion des membres et des contributions.</li>
                        <li>Suivi des bénéficiaires et des tours de tontine.</li>
                        <li>Notifications et rappels automatiques.</li>
                        <li>Rapports détaillés et historiques des transactions.</li>
                    </ul>
                </p>
            </article>
            <!-- /Article -->
            
            <!-- Sidebar -->
            <aside class="col-sm-4 sidebar sidebar-right">

                <div class="widget">
                    <h4>Fonctionnalités Clés</h4>
                    <ul class="list-unstyled list-spaces">
                        <li><a href="">Gestion des Membres</a><br><span class="small text-muted">Ajoutez et gérez les participants à votre tontine.</span></li>
                        <li><a href="">Suivi des Contributions</a><br><span class="small text-muted">Suivez les contributions de chaque membre.</span></li>
                        <li><a href="">Notifications Automatiques</a><br><span class="small text-muted">Recevez des rappels pour les échéances.</span></li>
                        <li><a href="">Rapports Détaillés</a><br><span class="small text-muted">Générez des rapports pour suivre l'évolution de votre tontine.</span></li>
                    </ul>
                </div>

            </aside>
            <!-- /Sidebar -->

        </div>
    </div>	<!-- /container -->
    

    <footer id="footer" class="top-space">

        <div class="footer1">
            <div class="container">
                <div class="row">
                    
                    <div class="col-md-3 widget">
                        <h3 class="widget-title">Contact</h3>
                        <div class="widget-body">
                            <p>+221 07 07 07 07 07<br>
                                <a href="mailto:contact@tontine.com">contact@tontine.com</a><br>
                                <br>
                                Touba, Senegal
                            </p>	
                        </div>
                    </div>

                    <div class="col-md-3 widget">
                        <h3 class="widget-title">Suivez-Nous</h3>
                        <div class="widget-body">
                            <p class="follow-me-icons clearfix">
                                <a href=""><i class="fa fa-twitter fa-2"></i></a>
                                <a href=""><i class="fa fa-facebook fa-2"></i></a>
                                <a href=""><i class="fa fa-instagram fa-2"></i></a>
                            </p>	
                        </div>
                    </div>

                    <div class="col-md-6 widget">
                        <h3 class="widget-title">À Propos</h3>
                        <div class="widget-body">
                            <p>
                                Notre application de gestion de tontine est conçue pour simplifier la vie des utilisateurs en offrant des outils puissants et faciles à utiliser.
                            </p>
                        </div>
                    </div>

                </div> <!-- /row of widgets -->
            </div>
        </div>

        <div class="footer2">
            <div class="container">
                <div class="row">
                    
                    <div class="col-md-6 widget">
                        <div class="widget-body">
                            <p class="simplenav">
                                <a href="{{ route('home') }}">Accueil</a> | 
                                <a href="{{ route('about') }}">À Propos</a> |
                                <a href="{{ route('contact') }}">Contact</a> |
                                <b><a href="{{ route('register') }}">S'inscrire</a></b>
                            </p>
                        </div>
                    </div>

                    <div class="col-md-6 widget">
                        <div class="widget-body">
                            <p class="text-right">
                                Copyright &copy; {{ date('Y') }}, Gestion de Tontine. Tous droits réservés.
                            </p>
                        </div>
                    </div>

                </div> <!-- /row of widgets -->
            </div>
        </div>
    </footer>	
		