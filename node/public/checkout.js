/* 
If the newPaymentIntentToken value is set to empty (""), include checkout.js in index.html. 
checkout.js is responsible of generating test payment intent based on the amount, title, and expiresIn values specified in constants.js.
These functions are included as an example of how you can generate and retrieve a payment intent.
*/

// create a test order (payment intent token)
function createOrder() {
  // Fetching the data from your server
    return fetch("http://localhost:4200/create-payment-intent", {
      method: "POST",
      headers: {"Content-Type": "application/json"},
      body: JSON.stringify({
        amount: amount,
        title: `${title}-${unique(new Date())}`,
        expiresIn: expiresIn,
      }),
    }).then(res=> res.json()).then((res) => {
        return res.paymentIntentToken;
    })
}

// create test payment intent api call
function getAsyncToken() {
  Promise.all([createOrder()]).then((res) => {
    loadcontent(res[0]);
  }).catch(() => {})
}

// function to generate unique string to be added for merchant reference
function unique(inputFormat) {
  function pad(s) { return (s < 10) ? '0' + s : s; }
  var d = new Date(inputFormat)
  var joinDate = [pad(d.getMonth()+1), pad(d.getDate()), d.getFullYear()].join('-');
  var joinTime = [pad(d.getHours()), pad(d.getMinutes()), pad(d.getSeconds())].join(':')
  return `${joinDate} ${joinTime}`; 
}