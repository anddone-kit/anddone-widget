<!DOCTYPE html>
<html>
<head>
    <title><?= APP_NAME ?></title>
</head>
<body>
    <h1>Welcome to <?= APP_NAME ?>!</h1>
    <p>This is the home page.</p>

  <head>
  <meta charset="utf-8" />
  <title>AndDone JS</title>
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <!--  Loading the JS From the AndDone -->
  <script src="https://paymentwidget.qat.anddone.com/andDone.js"></script>

  <!-- This is where client-side configurable values are defined.
  For each transaction on a server call, the following values must be defined: amount, title (merchant reference), expiresIn, paymentIntentToken. -->
  <script src="./constants.js"></script>

  <!-- If the newPaymentIntentToken value is set to empty (""), include checkout.js in index.html. 
 checkout.js is responsible of generating test payment intent based on the amount, title, and expiresIn values specified above. -->
  <script src="./checkout.js"></script>
  <!-- <script src="js/server.js"></script> -->
</head>

<body>
  <div>
    <!-- NOTE: To load the widget, use one of the methods provided.  -->

    <!-- default container -->

    <!-- <div payment-container > -->
    <!-- widget is inject -->
    <!-- </div>  -->

    <!-- Dynamic container example -->
    <div id="mywidget"></div>

  </div>

  <script>
    /* If you have a payment intent token, you may use it to create the widget; otherwise, call the get test token function from checkout.js */
    if (newPaymentIntentToken) {
      loadcontent(newPaymentIntentToken);
    } else {
      getAsyncToken();
    }

    /* 
    Invoke this function to load the widget.
    The pluginOption aids in widget customization; the theme is currently set to classic.
    container: "DIV_ID" //replace with div id 
    container is an <div> identifier in which widget is loaded. If no container value is specified, the default payment-container is used to load the widget.
    */
    function loadcontent(token) {
      let pluginOption = {
        theme: "classic", // classic, modern, minimal, vibrant
        container: "mywidget", // This is the  id of the div to render the widget. When utilizing a dynamic container, it is required.
      }

      // Initialize the plugin using a payment intent token and plugin options.
      let andDone = new AndDone(token, pluginOption);
      // After the widget has been loaded and is ready, use the onload function to perform some action. 
      andDone.onload = (plugin) => {
        // remove loader 
  
        plugin.addEvent("onbeforeSubmit", (data) => {
          console.log("before submit event");
        }); 

        plugin.addEvent("onAfterSubmit", (data) => {
            console.log("onAfterSubmit == payment successful or failed ", data)
    
            /* If the user wants to perform any action after the summary page, then use settimeout 
            to set a delay of a few seconds to perform the action. Refer to the below code. */
            if(data.transactionResult.success == true){
              // use this block for success action after summary page
              // setTimeout(()=>{
              //   window.open('http://www.google.com');
              // }, 500);
            }

            /* If the user wants to perform an action just after a successful transaction without 
            getting a summary page, then they can use the below block of code. */
            if(data.transactionResult.success == true){
              // use this block for success action without/before summary page
            }

            if(data.transactionResult.success == false){
              // use this block for failure action
            }

        }); 
      }
    }
  </script>
</body>
</body>
</html>
