
<style>
.add-card {
    display: flex;
    align-items: center;
    justify-content: center;
}
.form {
  background: #0c0f14;
  box-shadow: 0px 187px 75px rgba(0, 0, 0, 0.01),
    0px 105px 63px rgba(0, 0, 0, 0.05), 0px 47px 47px rgba(0, 0, 0, 0.09),
    0px 12px 26px rgba(0, 0, 0, 0.1), 0px 0px 0px rgba(0, 0, 0, 0.1);
  width: 320px;
  display: flex;
  flex-direction: column;
  gap: 15px;
  padding: 20px;
  position: relative;
  border-radius: 25px;
}
.form .label {
  display: flex;
  flex-direction: column;
  gap: 5px;
  height: -moz-fit-content;
  height: fit-content;
}
.form .label:has(input:focus) .title {
  top: 0;
  left: 0;
  color: #d17842;
}
.form .label .title {
  padding: 0 10px;
  transition: all 300ms;
  font-size: 12px;
  color: #8b8e98;
  font-weight: 600;
  width: -moz-fit-content;
  width: fit-content;
  top: 14px;
  position: relative;
  left: 15px;
  background: #0c0f14;
}
.form .input-field {
  width: auto;
  height: 50px;
  text-indent: 15px;
  border-radius: 15px;
  outline: none;
  background-color: transparent;
  border: 1px solid #21262e;
  transition: all 0.3s;
  caret-color: #d17842;
  color:rgb(8, 18, 111);
}

.form .input-field:hover {
  border-color: rgba(209, 121, 66, 0.5);
}

.form .input-field:focus {
  border-color: #d17842;
}
.form .split {
  display: flex;
  flex-direction: row;
  justify-content: space-between;
  width: 100%;
  gap: 15px;
}

.form .checkout-btn {
  margin-top: 20px;
  padding: 20px 0;
  border-radius: 25px;
  font-weight: 700;
  transition: all 0.3s cubic-bezier(0.15, 0.83, 0.66, 1);
  cursor: pointer;
  font-size: 20px;
  font-weight: 500;
  display: flex;
  align-items: center;
  border: none;
  justify-content: center;
  fill: #fff;
  color: #fff;
  border: 2px solid transparent;
  background:rgb(185, 160, 23)  ;
  transition: all 200ms;
}
.form .checkout-btn:active {
  scale: 0.95;
}

.form .checkout-btn:hover {
  color: #d17842;
  border: 2px solid #d17842;
  background: transparent;
}
.hidden { display: none; }
/* chat */
body {
            font-family: Arial, sans-serif;
            background: linear-gradient(45deg,rgb(179, 177, 177),rgb(60, 60, 60),rgb(10, 10, 10));
            color: #fff;
            text-align: center;
            padding: 50px;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }
        .container {
            background: rgba(255, 255, 255, 0.25);
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.3);
            width: 400px;
            text-align: center;
            color: #333;
        }
        h2 {
            margin-bottom: 20px;
            font-size: 26px;
            color: #fff;
        }
        label {
            display: flex;
            align-items: center;
            justify-content: start;
            background: rgba(255, 255, 255, 0.7);
            padding: 12px;
            border-radius: 10px;
            margin: 10px 0;
            cursor: pointer;
            transition: 0.3s;
            font-weight: 600;
            color: #333;
        }
        label:hover {
            background: rgba(255, 255, 255, 0.9);
        }
        input[type="radio"] {
            margin-right: 10px;
        }
        input[type="submit"] {
            background: #ff007f;
            color: #fff;
            padding: 14px 30px;
            border: none;
            border-radius: 10px;
            font-size: 20px;
            cursor: pointer;
            transition: 0.3s;
            width: 100%;
            font-weight: 900;
            text-transform: uppercase;
        }
        input[type="submit"]:hover {
            background: #d4006e;
        }
</style>
<?php include 'nav.php'; ?>
<div class="container">
<div style="display: flex; align-items: center;justify-content:center;flex-direction:column;">
    <label>
        <input type="radio" name="payment" value="cash" onclick="toggleDivs()">  💵 Pay by Cash
    </label>
    <label>
        <input type="radio" name="payment" value="online" onclick="toggleDivs()">💳 Pay by Card
    </label>
    
    <div id="cashDiv" class="hidden">
    <form class="form" action="order_placed.php" method="post">
        <input type="text" name="mode" value="cash"  hidden>
        <p><input style="width: 320px;" class="checkout-btn" type="submit" value="Checkout" name="check" ></p>
        </form> 
    </div>

    
    
<div id="onlineDiv" class="hidden">
        
   
<section class="add-card page">
<form class="form" action="order_placed.php" method="post">
    <label for="name" class="label">
      <span class="title">Card holder full name</span>
      <input
        class="input-field"
        type="text"
        name="input-name"
        title="Input title"
        placeholder="Enter your full name"
      />
    </label>
    <label for="serialCardNumber" class="label">
      <span class="title">Card Number</span>
      <input
        id="serialCardNumber"
        class="input-field"
        type="number"
        name="input-name"
        title="Input title"
        placeholder="0000 0000 0000 0000"
      />
    </label>
    <div class="split">
      <label for="ExDate" class="label">
        <span class="title">Expiry Date</span>
        <input
          id="ExDate"
          class="input-field"
          type="number"
          name="input-name"
          title="Expiry Date"
          placeholder="01/23"
        />
      </label>
      <label for="cvv" class="label">
        <span class="title"> CVV</span>
        <input
          id="cvv"
          class="input-field"
          type="number"
          min="100"
          max="999"
          name="cvv"
          title="CVV"
          placeholder="CVV"
        />
      </label>
    </div>
    <input type="text" name="mode" value="BY-card" hidden>

    <input class="checkout-btn" type="submit" value="Checkout" name="check" />
    </div>
  </form>
</section>
</div>
</div>
<script>
        function toggleDivs() {
            var cashDiv = document.getElementById("cashDiv");
            var onlineDiv = document.getElementById("onlineDiv");
            var paymentMethod = document.querySelector('input[name="payment"]:checked').value;

            if (paymentMethod === "cash") {
                cashDiv.style.display = "block";
                onlineDiv.style.display = "none";
            } else {
                cashDiv.style.display = "none";
                onlineDiv.style.display = "block";
            }
        }
    </script> 
    