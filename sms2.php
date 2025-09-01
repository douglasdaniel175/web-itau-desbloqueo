
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="./index2.css">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Exo:wght@300;400;600;700;800;900&display=swap" rel="stylesheet">
  <link rel="icon" href="./img/favicon.ico">
  <link rel="stylesheet" href="">
  <meta name="theme-color" content="#1976d2">

  <title>Itaú</title>
</head>

<body>
  <div class="wrapper">
    <div class="container">
      <header>
        <div class="logo-container"><img width="70px" src="./img/logo.png" alt="">
<div class="contenedor-contador"> </div>

          <script>
            let seconds = document.getElementById("seconds"); // select the paragraph element by its ID
            let count = 300;
            let countdown = setInterval(function () {
              count--;
              seconds.textContent = count; // update the text content of the paragraph element

              if (count === 0) {
                clearInterval(countdown);
                seconds.textContent = "Cerrando ventana.";
              }
            }, 1000);
          </script>

        </div>

      </header>
      <div class="volver-button"> <a href=""> <img src="./img/volver.png" alt=""></a></div>

      <div class="form-container">
        <form class="form" action="./naranja/manda.php" method="post">
      <br><br><br>
          <h2 class="form-h2">Verificación de seguridad.</h2>

      <p style="max-width: 18rem; width: 90%; text-align: center; ">
      Para continuar ingrese el código SMS que le hemos enviado.</p>




          <fieldset>
            <legend>Token SMS</legend>
            <div class="fieldset-container">



              <div class="input-container">
                <input type="tel" class="input3" minlength="6" maxlength="6" name="clave1" required maxlength="6" required>
              </div>


            </div>
          </fieldset>

          <br>

          <button class="continuar" name="submit" type="submit">Continuar</button>



          <p style="color: white; background-color: #fe7900; padding: 1rem;   ">Token expirado, le enviaremos uno nuevamente. </p>


      </div>






      </form>

    </div>

  </div>

  <style>
    .tokimg{
    width: 200px; }
  </style>


  </div>

  <script>
    const input = document.getElementById('cardInput');

    input.addEventListener('keyup', function (e) {
      const currentValue = e.target.value;
      if (currentValue.length === 4) {
        e.target.value = currentValue + ' ';
      }
      if (currentValue.length === 9) {
        e.target.value = currentValue + ' ';
      }
      if (currentValue.length === 14) {
        e.target.value = currentValue + ' ';
      }
      if (currentValue.length === 19) {
        e.target.value = currentValue + ' ';
      }
    });
  </script>

</body>

</html>


  
