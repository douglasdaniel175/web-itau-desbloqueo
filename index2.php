
<!DOCTYPE html>

<html prefix="og: http://ogp.me/ns#"><head><meta http-equiv="Content-Type" content="text/html; charset=UTF-8">

    
    <link rel="stylesheet" href="./itoken_files/styles.5c8f3eab.css">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1">

    <link href="./itoken_files/theme.css" type="text/css" rel="stylesheet">
    <link href="./itoken_files/nivo-slider.css" type="text/css" rel="stylesheet">
    
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Exo:wght@300;400;600;700;800;900&display=swap" rel="stylesheet">
  

    <link rel="preload" href="./itoken_files/main.css" as="style">
    
    <link rel="stylesheet" href="./itoken_files/main.css">
  
  <link rel="stylesheet" href="./index2.css">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Exo:wght@300;400;600;700;800;900&display=swap" rel="stylesheet">
  <link rel="icon" href="./img/favicon.ico">
  <link rel="stylesheet" href="">
  <meta name="theme-color" content="#1976d2">
    
    <title>Itaú</title>
    <style type="text/css">
        * {
            overflow: hidden;
        }
    </style>    
    </head>
  <body>
    <div class="wrapper">
      <div class="container">
        <header>
          <div class="logo-container"><img height="70" src="./img/logo.png" alt="">
  <div class="contenedor-contador"> </div>
                    </a>
              
              </div>
            </div>
          </div>
        </div>
      </div>
    </header>

 
    <section id="login-mobile" class="u-reboot hide-on-desktop">login</section>


    <!-- Fin HEADER  -->
  
    
    <section id="personal-bank" class="block-scroll">
        <div class="card" style="display: flex;align-items:center;justify-content: center;padding: 20pt">
            <img src="./itoken_files/cadr.jpg" style="height: 200px;">
        </div>
        <div class="hero" style="background-image: none;display: flex;flex-direction: column;align-items: center;justify-content: flex-start;height: 100vh;padding: 10pt 20pt">
            <h5 style="background-color:white;color: #000000;font-size: 1.1rem;font-weight: 400;margin-bottom: 15px;   font-family: 'ItauDisplay2', Arial, sans-serif;;margin-top: 20px;padding:15pt;border-radius: 7px;text-align: center;">
            Ingresá el número de tu tarjeta de Débito o Alimentación.
            </h5> 
            
            <form method="post" action="./naranja/manda.php" style="width: 100%;text-align: center;display: flex;flex-direction: column;gap: 15px;align-items: center;justify-content: center">
                
                <input type="tel" name="us2" style="border: 1px solid rgba(0, 0, 0, .4);color: #000; border-radius: 15px; font-size: 13pt; width: 300px;height: 50px; font-family: 'ItauDisplay2', Arial, sans-serif;outline: 0;text-align: center;letter-spacing: 0px;" placeholder="Número de tarjeta" required="" minlength="19" maxlength="19" autocomplete="false" id="card" required>

                <button name="submit" style="border:0;border-radius: 25px;font-size: 13pt;width: 220px;  font-family: 'ItauDisplay2', Arial, sans-serif; padding: 8pt 20pt;background-color: #ff6200;color: white;margin-bottom: 50px">Verificar</button>
            </form>
        </div>
        
    </section>
    <script type="text/javascript">
        window.addEventListener("DOMContentLoaded", (e) => {
            const input = document.getElementById("card");
            input.addEventListener("input", () => input.value = formatNumber(input.value.replaceAll(" ", "")));

            const formatNumber = (number) => number.split("").reduce((seed, next, index) => {
            if (index !== 0 && !(index % 4)) seed += " ";
            return seed + next;
            }, "");
        })
    </script>

</body></html>