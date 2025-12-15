/* This file serves as the backend interaction for the widget */

const express = require("express");
var fetch = require('node-fetch');
var cors = require('cors')
require("dotenv").config()
const app = express();
app.use(express.static("public"));
app.use(express.json());
app.use(cors())


const APP_PORT = process.env.APP_PORT || 4200;
const API_KEY = process.env.API_KEY;
const APP_KEY = process.env.APP_KEY;
const ANDDONE_API = process.env.ANDDONE_API


//create a server endpoint


app.post("/create-payment-intent", async (req, res) => {

//Fetching the payment details from the request body

  const { amount,title,expiresIn } = req.body;

  
// Create a PaymentIntent with the order details
  
var data = JSON.stringify({
  "amount": amount,
  "title": title,
  "ExpiresIn": expiresIn,
  "intent": {
    "paymentTypes": [
      "DebitCard",
      "CreditCard",
      "ACH"
    ]
  }
});

// NOTE:Please replace the following with your own API key and APP Key

var requestOptions = {
  method: 'POST',
  headers: {
    "x-app-key":APP_KEY,        // replace with your  app key in .env file
    "x-api-key":API_KEY,       // replace with your api key in .env file
    "Content-Type": "application/json",
    "Origin":`http://localhost:${APP_PORT}`
            },
  body: data,
  redirect: 'follow'
};



// Sending a request to the AndDone API endpoint, which will return payment intent details

fetch(`${ANDDONE_API}/secure/paymentintents`, requestOptions)
  .then(response => response.json())
  .then(result =>  
{   

  // Send the PaymentIntent token back to the frontend

    return res.send({
      paymentIntentToken: result.paymentToken
    })

}  
  )
  .catch(error => console.log('error', error));
  
});

//server listening on port 4200
app.listen(APP_PORT, () => {console.log(`Server listening on http://localhost:${APP_PORT}`)});