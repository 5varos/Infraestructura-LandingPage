<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Despliegue Cloud - Docker en AWS</title>
  <style>
    body { font-family: Arial, sans-serif; background: #0f172a; color: #f8fafc; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
    .card { background: #1e293b; padding: 2.5rem; border-radius: 12px; box-shadow: 0 10px 25px rgba(0,0,0,0.4); text-align: center; max-width: 500px; }
    h1 { color: #38bdf8; margin-bottom: 0.5rem; }
    .badge { background: #0284c7; padding: 4px 12px; border-radius: 20px; font-size: 0.85rem; }
  </style>
</head>
<body>
  <div class="card">
    <span class="badge">AWS EC2 + Docker Hub</span>
    <h1>Despliegue Exitoso en la Nube</h1>
    <p>Imagen: <strong>wazaa20/web-practica:v1</strong></p>
    <p>Servidor: Apache + PHP <?php echo phpversion(); ?></p>
    <p>Host del Contenedor: <?php echo gethostname(); ?></p>
  </div>
</body>
</html>
