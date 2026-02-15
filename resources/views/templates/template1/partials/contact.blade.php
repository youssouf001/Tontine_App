<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Application de gestion de tontine">
    <meta name="author" content="Votre Nom">
    
    <title>Contact - Gestion de Tontine</title>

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
                    <li><a href="{{ route('about') }}">À Propos</a></li>
                    <li class="active"><a href="{{ route('contact') }}">Contact</a></li>
                    <li><a class="btn" href="{{ route('login') }}">CONNEXION / INSCRIPTION</a></li>
                </ul>
            </div><!--/.nav-collapse -->
        </div>
    </div> 
    <!-- /.navbar -->

    <header id="head" class="secondary"></header>

    <!-- container -->
    <div class="container">

        <ol class="breadcrumb">
            <li><a href="{{ route('home') }}">Accueil</a></li>
            <li class="active">Contact</li>
        </ol>

        <div class="row">
            
            <!-- Article main content -->
            <article class="col-sm-9 maincontent">
                <header class="page-header">
                    <h1 class="page-title">Contactez-Nous</h1>
                </header>
                
                <p>
                    Nous serions ravis d'avoir de vos nouvelles. Vous avez des questions ou des suggestions ? Remplissez le formulaire ci-dessous, et nous vous répondrons dès que possible.
                </p>
                <br>
                    <form method="POST" action="{{ route('contact.submit') }}">
                        @csrf
                        <div class="row">
                            <div class="col-sm-4">
                                <input class="form-control" type="text" name="name" placeholder="Nom" required>
                            </div>
                            <div class="col-sm-4">
                                <input class="form-control" type="email" name="email" placeholder="Adresse E-mail" required>
                            </div>
                            <div class="col-sm-4">
                                <input class="form-control" type="text" name="phone" placeholder="Téléphone">
                            </div>
                        </div>
                        <br>
                        <div class="row">
                            <div class="col-sm-12">
                                <textarea placeholder="Votre message..." class="form-control" name="message" rows="9" required></textarea>
                            </div>
                        </div>
                        <br>
                        <div class="row">
                            <div class="col-sm-6">
                                <label class="checkbox"><input type="checkbox" name="newsletter"> S'inscrire à la newsletter</label>
                            </div>
                            <div class="col-sm-6 text-right">
                                <input class="btn btn-action" type="submit" value="Envoyer le message">
                            </div>
                        </div>
                    </form>

            </article>
            <!-- /Article -->
            
            <!-- Sidebar -->
            <aside class="col-sm-3 sidebar sidebar-right">

                <div class="widget">
                    <h4>Adresse</h4>
                    <address>
                        Touba, Senegal
                    </address>
                    <h4>Téléphone :</h4>
                    <address>
                        +221 78 464 37 40
                    </address>
                </div>

            </aside>
            <!-- /Sidebar -->

        </div>
    </div>	<!-- /container -->
	
	<section class="container-full top-space">
		<div id="map"></div>
	</section>

    <footer id="footer">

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
		