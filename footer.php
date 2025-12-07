<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="css/all.css">
    <style>
        *
        {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            
        }
        .footer
        {
            width: 100%;
            padding: 5px;
            display: flex;
        }
        .row1
        {
            width: 20%;
            height: 350px;
            text-align: center;
            padding: 5px;
        }
        .al1
        {
            margin-top: 50px;
            text-align: center;
        }
        .al1 img
        {
           width: 125px;
           height: 100px;
           margin-bottom: 10px;
        }
        .al2
        {  
            margin: auto;
            width: 90%;
            font-size: 22.5px;
            color: black;
        }
        .al3
        {
            display: flex;
            justify-content: space-evenly;
            margin-top: 10px;
        }
        .al4
        {
         font-size: 25px;
        }
        .bl1
        {
            margin: auto;
            width: fit-content;
            margin-top: 60px;
            text-align: center;
            font-size: 25px;
        }
    .bl1 li
    {
        text-align: left;
        margin-top: 25px;
        list-style: none;
    }
    .bl1 li ul
    {
        margin-top: 5px;
        transition: 0.9s;
        color: black;
        &:hover
        {
            color: #eaab49;
            cursor: pointer;
        }
    }
    .cl1
    {
        margin-top: 10px;
        color: black;
    }
   .dl1
   {
    color: #eaab49;
   }
   .copy
   {
    margin: auto;
    width: 95%;
    height: 50px;
    display: flex;
    align-items: center;
    justify-content: space-between;
   }
   .ml1
   {
          font-size: 25px;
   }
   .ml3
   {
    display: flex;
    font-size: 25px;
    color: #eaab49;
   }
   .ml4
   {
    padding: 5px;
    margin-left: 5px;
    transition: 0.9s;
    box-shadow: rgba(0, 0, 0, 0.35) 0px 5px 15px;
    &:hover
    {
        background-color: #eaab49;
        color: red;
        cursor: pointer;
        
    }
   }

    </style>
</head>
<body>
    <div class="footer">
       <div class="row1">
        <div class="al1"><img src="img/logo_4fb2fd33-71bc-449e-ba9f-517aafe2b723.webp" alt=""></div>
        <div class="al2">Tortor neque egestas augue, eu vulputate magna eros eu erat.</div>
        <div class="al3">
            <div class="al4"><i class="fa-brands fa-cc-visa"></i></div>
            <div class="al4"><i class="fa-brands fa-paypal"></i></div>
            <div class="al4"><i class="fa-brands fa-cc-mastercard"></i></div>
            <div class="al4"><i class="fa-brands fa-cc-amex"></i></div>
            <div class="al4"><i class="fa-brands fa-google-pay"></i></div>
        </div>
       </div>
       <div class="row1">
        <div class="bl1">Services
            <li>
                <ul>About vegist</ul>
                <ul>Faq's</ul>
                <ul>Contact us</ul>
                <ul>News</ul>
                <ul>Store location</ul>
            </li>
        </div>
       </div>
       <div class="row1">
       <div class="bl1">Privacy & terms
            <li>
                <ul>Payment policy
                </ul>
                <ul>Privacy policy</ul>
                <ul>Return policy</ul>
                <ul>Shipping policy</ul>
                <ul>Terms & conditions</ul>
            </li>
        </div>
       </div>
       <div class="row1">
       <div class="bl1">My account

            <li>
                <ul>My account
                </ul>
                <ul>My cart
                </ul>
                <ul>Order history
                </ul>
                <ul>My wishlist</ul>
                <ul>My address</ul>
            </li>
        </div>
       </div>
       <div class="row1">
       <div class="bl1">Location
        <div class="cl1"><span class="dl1"><i class="fa-solid fa-location-dot"></i></span>  7882 Longbranch rd wooster parck lbans, australia</div>
        <div class="cl1"><span class="dl1"><i class="fa-solid fa-phone"></i></span>+91 9974764098
        support@gmail.com</div>
       </div> 
    </div>
    </div>
    <hr>
    <div class="copy">
        <div class="ml1">Copyright © 2025 by spacingtech</div>
        <div class="ml2">
            <div class="ml3">
                <div class="ml4"><i class="fa-brands fa-whatsapp"></i></div>
                <div class="ml4"><i class="fa-brands fa-facebook"></i></div>
                <div class="ml4"><i class="fa-brands fa-twitter"></i></div>
                <div class="ml4"><i class="fa-brands fa-instagram"></i></div>
                <div class="ml4"><i class="fa-brands fa-pinterest"></i></div>
                <div class="ml4"><i class="fa-brands fa-youtube"></i></div>
            </div>
        </div>
    </div>
</body>
</html>