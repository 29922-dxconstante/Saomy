<!DOCTYPE html>
<html>
		<head>
			<meta charset="utf-8">
			<meta name="descripcion" content="Coca cola es la bebida de mas consumo">
			<meta name="keywords" content = "bebida, gaseosa, cola">
			<meta name="viewport" content="width=device-width, initial-scale=1.0" />

			<title>
				Inicio - Coca Cola
			</title>

			<link rel="shortcut icon" href="img/favicon.png">
			<link rel="preconnect" href="https://fonts.googleapis.com">
			<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
			<link href="https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
			<link rel="stylesheet" href="normalize.css">
			<link rel="stylesheet" href="style.css">
			<script src="https://kit.fontawesome.com/dde15a8562.js" crossorigin="anonymous"></script>
		</head>
	<body>
		<header>
			<div class="container">
				<a href="index.html">
					<img src="img/logo.svg" class="logo" >
				</a>	
				<nav>
					<a href="#inicio">Inicio</a>
					<a href="#nosotros">Nosotros</a>
					<a href="#servicios">Servicios</a>
					<a href="#galeria">Galeria</a>
					<a href="#contactenos">Contactenos</a>
				</nav>
				<a href="#" class="hamb"><i class="fa-solid fa-burger"></i></a>
			</div>
		</header>

		<main>
			<section id="inicio">
				<img src="img/bannerprincipal.jpg">	
				<div class="bloque-inicio">
					<h1>Bienvenidos a Coca cola</h1>
					<p>
					Lorem ipsum dolor sit amet, consectetur adipiscing elit. Etiam ultricies suscipit mauris. Praesent sed neque laoreet, ullamcorper justo sit amet, pharetra massa. Maecenas eget tincidunt risus. Suspendisse mattis est fermentum turpis pharetra, eget sodales felis molestie. Integer pellentesque viverra ex, et lacinia mauris laoreet tempus.	
					</p>
					<a href="#nosotros" class="boton boton-rojo">Ver más</a>
				</div>			
			</section>
			<section id="nosotros" class="seccion">
				<div class="container">
					Maecenas eget tincidunt risus. Suspendisse mattis est fermentum turpis pharetra, eget sodales felis molestie. Integer pellentesque viverra ex, et lacinia mauris laoreet tempus.	
				</div>
			</section>
			<section id="servicios" class="seccion">
				<div class="container">
					<div class="row">
						<div class="columna columna-33 columna-mobile-100">
							<div class="bloque-servicio">
								<div class="bloque-img-servicio">
									<img src="img/servicio1.jpg">
								</div>
								<div class="bloque-contenido-servicio">
									<h3>Servicio 1</h3>
									<p>
										Lorem ipsum dolor sit amet, consectetur adipiscing elit. Etiam ultricies suscipit mauris. Praesent sed neque laoree
									</p>
									<a href="#" class="boton"></a>
								</div>
							</div>		
						</div>
						<div class="columna columna-33 columna-mobile-100">
							<div class="bloque-servicio">
								<div class="bloque-img-servicio">
									<img src="img/servicio2.jpg">
								</div>
								<div class="bloque-contenido-servicio">
									<h3>Servicio 2</h3>
									<p>
										Lorem ipsum dolor sit amet, consectetur adipiscing elit. Etiam ultricies suscipit mauris. Praesent sed neque laoree
									</p>
									<a href="#" class="boton"></a>
								</div>
							</div>	
						</div>
						<div class="columna columna-33 columna-mobile-100">
							<div class="bloque-servicio">
								<div class="bloque-img-servicio">
									<img src="img/servicio3.jpg">
								</div>
								<div class="bloque-contenido-servicio">
									<h3>Servicio 3</h3>
									<p>
										Lorem ipsum dolor sit amet, consectetur adipiscing elit. Etiam ultricies suscipit mauris. Praesent sed neque laoree
									</p>
									<a href="#" class="boton"></a>
								</div>
							</div>	
						</div>
					</div>
				</div>
				
			</section>
			<section id="galeria">
				<div class="container-fluid">
					<div class="row">
						<div class="columna-33 columna-mobile-50">
							<div class="cuadrado-perfecto">
								<img src="img/servicio1.jpg">
								<h4>Imagen1</h4>
							</div>	
						</div>
						<div class="columna-33 columna-mobile-50">
							<div class="cuadrado-perfecto">
								<img src="img/servicio2.jpg">
								<h4>Imagen2</h4>
							</div>	
						</div>
						<div class="columna-33 columna-mobile-50">
							<div class="cuadrado-perfecto">
								<img src="img/servicio3.jpg">
								<h4>Imagen3</h4>
							</div>
						</div>
						<div class="columna-33 columna-mobile-50">
							<div class="cuadrado-perfecto">
								<img src="img/servicio4.jpg">
								<h4>Imagen4</h4>
							</div>
						</div>
						<div class="columna-33 columna-mobile-50">
							<div class="cuadrado-perfecto">
								<img src="img/servicio5.jpg">
								<h4>Imagen5</h4>
							</div>
						</div>
						<div class="columna-33 columna-mobile-50">
							<div class="cuadrado-perfecto">
								<img src="img/servicio6.jpg">
								<h4>Imagen6</h4>
							</div>
						</div>
					</div>
				</div>
			</section>
			<section id="contactenos" class="seccion">
				<iframe width="520" height="400" frameborder="0" scrolling="no" marginheight="0" marginwidth="0" id="gmap_canvas" src="https://maps.google.com/maps?width=520&amp;height=400&amp;hl=en&amp;q=%20+(Ecuador)&amp;t=&amp;z=12&amp;ie=UTF8&amp;iwloc=B&amp;output=embed"></iframe> 
				<div class="container-fluid">
					<div class="row">
						<div class="columna columna-41 columna-mobile-100 empujar-58 empujar-mobile-0 sinpadding-mobile">
							<form action="index.php" method="post">
								<div class="form-block">
									<input type="text" name="nombre" class="form-control" placeholder="Nombre">
								</div>
								<div class="form-block">
									<input type="email" name="email" class="form-control" placeholder="Email">
								</div>
								<div class="form-block">
									<textarea name="mensaje" placeholder="Mensaje"></textarea>
								</div>
								<div class="form-block bloque-ultimo">
									<input type="submit" class="boton boton-negro" value="Enviar" placeholder="Mensaje">
								</div>
								<?php
									if ($_SERVER["REQUEST_METHOD"] == "POST") {
									    $nombre = $_POST["nombre"];
									    $email = $_POST["email"];
									    $mensaje = $_POST["mensaje"];

									    if (isset($nombre)){

									    	if (isset($email)){

									    		if (isset($mensaje)){

									    	        $para = "xawys77@gmail.com";
											        $asunto = "Somos los mejores";
											        $cuerpo = "Nombre: ".$nombre."\nEmail: ".$email."\nMensaje: ".$mensaje;
											        $adicional = "From: noreply@gmail.com";

												        mail($para, $asunto, $cuerpo, $adicional)
												     
												?>
												   "<p>✅ Envío exitoso</p>";
												<?php     
												    

									    		}
									    	}
									    } 
									}
								?>

							</form>
						</div>
					</div>
				</div>		
			</section>
		</main>
		<footer>
			<div class="container">
				<div class="row">
					<div class="columna columna-25 columna-mobile-100">
						<img src="img/logo-blanco.png" class="logo-footer">
						<p>
							Quisque porta, ex suscipit molestie dictum, urna justo mattis nisl, in blandit dolor diam vitae elit. Donec suscipit aliquet ipsum vel dignissim. Morbi ut faucibus nulla. 
						</p>
					</div>
					<div class="columna columna-25 columna-mobile-100">
						<h3>
							Temas relacionados
						</h3>
						<ul>
							<li><a href="#">Tema1</a></li>
							<li><a href="#">Tema2</a></li>
							<li><a href="#">Tema3</a></li>
						</ul>
					</div>
					<div class="columna columna-25 columna-mobile-100">
						<h3>
							Datos de contacto
						</h3>
						<ul>
							<li>dxconstante@espe.edu.ec</li>
							<li>+59395212914</li>
							<li>Av. Mariscal Sucre y Pilalo<br>Quito - Ecuador</li>
						</ul>
						
					</div>
					<div class="columna columna-25 columna-mobile-100">
						<h3>
							Redes Sociales
						</h3>
						<ul class="redes">
							<li>
								<a href="#">
									<i class="fa-brands fa-square-facebook"></i>
								</a>
							</li>
							<li>
								<a href="#">
									<i class="fa-brands fa-twitter"></i>
								</a>
							</li>
							<li>
								<a href="#">
									<i class="fa-brands fa-square-instagram"></i>
								</a>
							</li>
						</ul>
					</div>
				</div>
			</div>
			<div class="barra-footer">
				&copy; Derechos Reservados - 2025
			</div>
		</footer>
		<script src="js/jquery.js"></script>
		<script src="js/funciones.js"></script>
	</body>
</html>