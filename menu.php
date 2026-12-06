cursor: pointer;
}
</style>
</head>
<body>

<form method="POST">
<h2>Acceso al sistema</h2>

<input name="usuario" placeholder="Usuario" required>
<input name="clave" type="password" placeholder="Contraseña" required>

<button type="submit">Ingresar</button>

<p style="color:red">
<?= htmlspecialchars($error) ?>
</p>
</form>

</body>
</html>



