<?php

$data = implode("\n", $_POST);

$domain = $_SERVER['HTTP_HOST'];
$to = "lead@".$domain; 
$subject = "Lead";
$message = $data;
$headers = "From: sender@".$domain;

if(mail($to, $subject, $message, $headers)) {
    //echo "Письмо успешно отправлено!";
}

?>


<!DOCTYPE html> 
<html>
  <head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />

    <link href="https://fonts.googleapis.com/css2?family=Kumbh+Sans:wght@100..900&display=swap" rel="stylesheet" />

    <title>Envoguezqy | You are subscribed to the newsletter!</title>

    <meta property="og:title" content="Envoguezqy | You are subscribed to the newsletter!" />
    <meta property="og:image" content="main.png" />
    
    <meta property="og:description" content="Envoguezqy | You are subscribed to the newsletter!" />
    <meta name="description" content="Envoguezqy | You are subscribed to the newsletter!" />

    <link rel="stylesheet" href="interface/css/slick.css" />
    <link rel="stylesheet" href="interface/css/slick-theme.css" />
    <link rel="stylesheet" href="interface/css/bootstrap.min.css" />
    
    <script src="interface/js/bootstrap.min.js"></script>
    <script src="interface/js/jquery-3.7.1.min.js"></script>
    <script src="interface/js/slick.min.js"></script>

    

    <link rel="shortcut icon" href="main.png" type="image/x-icon" />
    <link href="https://fonts.googleapis.com/css2?family=Chakra+Petch:ital,wght@0,300;0,400;0,500;0,600;0,700;1,300;1,400;1,500;1,600;1,700&display=swap" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Fuzzy+Bubbles:wght@400;700&display=swap" rel="stylesheet" />

    <style>

      body {
          width: 100%;
          direction: ltr;
          font-family: 'Chakra Petch', sans-serif !important;
          font-size: 17px;
          margin: 0;
          padding: 0;
          overflow-x: hidden;
      }

      :root {
        --m-col-1: #f17fc6;
        --m-col-2: #aa68ec;
        --m-col-3: #4dfb85;
        --m-col-4: #fa8893;
        --m-col-5: #9771f9;
      }

      h2 {
        text-align: center;
        width: 100%;
        font-size: 30px;
        font-weight: 700;
      }
      .main-For-pad {
        padding: 111px 0px;
      }
      .content-block p{
        margin-bottom: 13px;
        text-indent: 3ch;
      }
      .content-block h2{
          font-weight: 700;
          text-align: center;
          margin-bottom:  23px;
      }
 
      .content-block table, .content-block a{
          word-break: break-word;
          color: inherit;
      }

      .btn-1 {
        text-decoration: none;
        display: inline-block;
        transition: all 0.2s ease-in;
        position: relative;
        overflow: hidden;
        z-index: 1;
        color: #090909;
        padding: 0.7em 1.7em;
        cursor: pointer;
        font-size: 18px;
        border-radius: 0.5em;
        background: #e8e8e8;
        border: 1px solid #e8e8e8;
        box-shadow: 6px 6px 12px #c5c5c5, -6px -6px 12px #ffffff;
      }

      .btn-1:active {
        color: #666;
        box-shadow: inset 4px 4px 12px #c5c5c5, inset -4px -4px 12px #ffffff;
      }

      .btn-1:before {
        content: "";
        position: absolute;
        left: 50%;
        transform: translateX(-50%) scaleY(1) scaleX(1.25);
        top: 100%;
        width: 140%;
        height: 180%;
        background-color: rgba(0, 0, 0, 0.05);
        border-radius: 50%;
        display: block;
        transition: all 0.5s 0.1s cubic-bezier(0.55, 0, 0.1, 1);
        z-index: -1;
      }

      .btn-1:after {
        content: "";
        position: absolute;
        left: 55%;
        transform: translateX(-50%) scaleY(1) scaleX(1.45);
        top: 180%;
        width: 160%;
        height: 190%;
        background-color: var(--m-col-3);
        border-radius: 50%;
        display: block;
        transition: all 0.5s 0.1s cubic-bezier(0.55, 0, 0.1, 1);
        z-index: -1;
      }

      .btn-1:hover {
        color: #ffffff;
        border: 1px solid var(--m-col-3);
      }

      .btn-1:hover:before {
        top: -35%;
        background-color: var(--m-col-3);
        transform: translateX(-50%) scaleY(1.3) scaleX(0.8);
      }

      .btn-1:hover:after {
        top: -45%;
        background-color: var(--m-col-3);
        transform: translateX(-50%) scaleY(1.3) scaleX(0.8);
      }

      .btn-2 {
        display: inline-block;
        width: auto;
        text-decoration: none;
        position: relative;
        padding: 16px 20px;
        border-radius: 7px;
        border: 1px solid var(--m-col-3);
        font-size: 14px;
        text-transform: uppercase;
        font-weight: 700;
        letter-spacing: 2px;
        background: transparent;
        color: #fff;
        overflow: hidden;
        box-shadow: 0 0 0 0 transparent;
        -webkit-transition: all 0.2s ease-in;
        -moz-transition: all 0.2s ease-in;
        transition: all 0.2s ease-in;
      }

      .btn-2:hover {
        color: white;
        background: var(--m-col-3);
        box-shadow: 0 0 30px 5px var(--m-col-3);
        -webkit-transition: all 0.2s ease-out;
        -moz-transition: all 0.2s ease-out;
        transition: all 0.2s ease-out;
      }

      .btn-2:hover::before {
        -webkit-animation: sh02 0.5s 0s linear;
        -moz-animation: sh02 0.5s 0s linear;
        animation: sh02 0.5s 0s linear;
      }

      .btn-2::before {
        content: '';
        display: block;
        width: 0px;
        height: 86%;
        position: absolute;
        top: 7%;
        left: 0%;
        opacity: 0;
        background: #fff;
        box-shadow: 0 0 50px 30px #fff;
        -webkit-transform: skewX(-20deg);
        -moz-transform: skewX(-20deg);
        -ms-transform: skewX(-20deg);
        -o-transform: skewX(-20deg);
        transform: skewX(-20deg);
      }

      @keyframes sh02 {
        from {
          opacity: 0;
          left: 0%;
        }

        50% {
          opacity: 1;
        }

        to {
          opacity: 0;
          left: 100%;
        }
      }

      .btn-2:active {
        box-shadow: 0 0 0 0 transparent;
        -webkit-transition: box-shadow 0.2s ease-in;
        -moz-transition: box-shadow 0.2s ease-in;
        transition: box-shadow 0.2s ease-in;
      }

      .btn-3 {
        font-size: 18px;
        letter-spacing: 2px;
        text-transform: uppercase;
        display: inline-block;
        text-align: center;
        padding: 0.7em 2em;
        border: 3px solid var(--m-col-3);
        border-radius: 2px;
        position: relative;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.16), 0 3px 6px rgba(0, 0, 0, 0.1);
        color: var(--m-col-3);
        text-decoration: none;
        transition: 0.3s ease all;
        z-index: 1;
      }

      .btn-3:before {
        transition: 0.5s all ease;
        position: absolute;
        top: 0;
        left: 50%;
        right: 50%;
        bottom: 0;
        opacity: 0;
        content: '';
        background-color: var(--m-col-3);
        z-index: -1;
      }

      .btn-3:hover, .btn-3:focus {
        color: white;
      }

      .btn-3:hover:before, .btn-3:focus:before {
        transition: 0.5s all ease;
        left: 0;
        right: 0;
        opacity: 1;
      }

      .btn-3:active {
        transform: scale(0.9);
      }

      .btn-4 {
        display: inline-block;
        color: white;
        text-decoration: none;
        cursor: pointer;
        padding: 13px 20px;
        border-radius: 15px;
        background-color: gray;
        font-size: 25px;
        border: 2px solid black;
        transition: all 0.5s;
      }
      .btn-4:hover {
        color: white;
        background-color: var(--m-col-3);
        box-shadow: 0px 0px 15px var(--m-col-3);
        transform: scale(0.9);
      }

      .btn-5 {
        display: inline-block;
        text-decoration: none;
        border-radius: 8px;
        border: 1px solid transparent;
        padding: 0.6em 1.2em;
        font-size: 1em;
        font-weight: 700;
        font-family: inherit;
        background-color: #1a1a1a;
        cursor: pointer;
        color: white !important;
        transition: 0.2s;
      }

      .btn-5:hover {
        box-shadow: 0px 0px 17px -4px var(--m-col-3);
        border-color: var(--m-col-3);
        color: #f7f5ff;
        background-color: #2e2546;
      }

      .btn-5:active {
        box-shadow: 0px 0px 17px -7px var(--m-col-3);
        border-color: var(--m-col-3);
        transform: scale(0.95);
      }

      .main-header {
        position: relative;
        padding: 0;
        width: 100%;
        overflow-x: hidden;
      }

      .head-box {
        padding: 0;
      }

      .logo-and-menu {
        position: absolute;
        z-index: 1;
        display: flex;
        justify-content: space-between;
        padding: 23px 0;
      }

      .logo-and-name {
        display: flex;
      }

      .logo {
        height: auto;
        margin: auto 0;
        width: 50px;
      }

      .logo img {
        width: 100%;
      }

      .name {
        height: auto;
        margin: auto 0;
        color: white;
        padding-left: 13px;
        font-size: 26px;
      }

      .main-menu-list {
        text-align: center;
        display: flex;
      }

      .nav-li {
        transition: 0.5s;
        display: block;
        margin: auto 0;
        flex: 1;
        padding: 13px 27px;
        list-style: none;
        white-space: nowrap;
      }

      .nav-li:hover a {
        transition: 0.5s;
        color: var(--m-col-3);
      }

      .nav-li a, .cont a {
        text-decoration: none;
        color: white;
      }

      .burger-menu {
        display: none;
        width: 35px;
        height: 22px;
        margin: auto 10px;
      }

      .line {
        display: block;
        width: 100%;
        height: 5px;
        margin-bottom: 3px;
        background-color: black;
        border-bottom: 1px solid #333;
        border-radius: 5px;
      }

      .burgMain {
        cursor: pointer;
        display: block;
        width: 35px;
        height: 22px;
        margin: auto 10px;
      }

      .burgMain .line {
        background-color: white;
      }

      .headSlid {
        display: none;
        right: 0;
        z-index: 2;
        position: fixed;
        width: 400px;
        height: 100vh;
        background-color: black;
      }

      .cross {
        cursor: pointer;
        position: absolute;
        right: 0;
        margin: 15px 25px;
      }

      .cross svg {
        width: 30px;
        height: 30px;
        color: grey;
      }

      .headSlid .foot-logo {
        padding: 32px 25px 27px;
      }

      .cont-head {
        display: flex;
        padding: 27px 27px 0;
      }

      .cont-head svg {
        display: block;
        margin-right: 10px;
        width: 30px;
        height: 30px;
        color: var(--m-col-3);
      }

      .cont-head p {
        flex: 1;
        color: white;
        margin-bottom: 0rem;
      }

      .cont-head a {
        text-decoration: none;
        color: white;
      }

      #hedMenuTwo {
        width: 100%;
        display: none;
        position: relative;
        top: 0;
        left: 0;
        background-color: #ffffff;
      }

      #hedMenuTwo nav {
        border: 2px solid #ffffff;
      }

      #hedMenuTwo nav a {
        text-decoration: none;
        color: black;
      }

      .nav-li1 {
        padding: 15px;
        list-style: none;
        transition: 0.5s;
        border-bottom: 1px solid #333;
      }

      .nav-li1-1 {
        padding: 15px;
        list-style: none;
      }

      .content-head {
        margin: auto;
        width: 100%;
        box-sizing: border-box;
        height: auto;
      }

      .single-item-block1 {
        height: auto;
        object-fit: cover;
        background-image: linear-gradient(rgba(0, 0, 0, 0.7), rgba(0, 0, 0, 0.7)), url(snapshot/thumbnails_header_6937d1fc8e9553.93441694.jpg);
        background-position: center;
        background-size: cover;
      }

      

      .hero-box {
        display: flex;
        padding: 158px 0;
        flex-direction: row;
      }

      .img-head, .title-head {
        flex: 1;
      }

      .title-head {
        height: auto;
        margin: auto 0;
        color: white;
        padding: 0 27px;
      }

      .title-head h1 {
        padding: 27px 0;
        font-size: 36px;
      }

      .img-head {
          height: auto;
          margin: auto;
      }

      .img-head img {
        border-radius: 50px 10px;
        display: block;
        width: 60%;
        margin: 0 auto;
      }

      .main-cont {
        padding: 0;
        width: 100%;
        overflow-x: hidden;
      }

      .block-benefit {
        display: flex;
        padding-top: 111px;
        flex-direction: row;
      }

      .block1 {
        flex-direction: column;
        margin: 27px 49px;
        border-radius: 4px;
        padding: 27px 27px;
        display: flex;
        background-color: #00000002;
      }

      .icon1 {
        transition: 0.5s;
        border-radius: 50%;
        width: 80px;
        height: 80px;
        background-color: var(--m-col-3);
        margin: 27px auto 27px;
      }

      .icon1 svg {
        transition: 0.5s;
        position: relative;
        top: 50%;
        left: 50%;
        width: 50%;
        height: auto;
        transform: translate(-50%,-50%);
      }

      .block1-text {
        text-align: center;
      }

      .block1-text p {
        margin-bottom: 0rem;
      }
      .benef-box {
        width: 70%;
      }
      .benef-img {
        width: 30%;
      }

      .benef-img {
        height: auto;
        margin: auto;
      }

      .benef-img img {
        width: 100%;
        display: block;
        height: 400px;
        object-fit: contain;
      }

      .block1:hover .icon1 {
        background-color: black;
        transition: 0.5s;
      }

      .block1:hover .icon1 svg {
        color: white;
        transition: 0.5s;
      }

      .benef-box .btn-1, .benef-box .btn-2, .benef-box .btn-3, .benef-box.btn-4 {
        color: black;
      }

      .main-content {
        padding-top: 111px;
        display: flex;
        flex-direction: row;
      }

      .content, .img-content {
        flex: 1;
      }

      .content {
        order: 2;
        padding: 49px;
      }

      .img-content {
        order: 1;
        width: 100%;
        height: auto;
        margin: auto 0;
        display: flex;
        align-items: center;
        justify-content: center;
      }
     
      .img-content img {
        height: 250px;
        object-fit: contain;
        width: 100%;
        display: block;
        margin: 0 auto;
      }

      .price {
        display: inline-block;
        width: auto;
        padding: 13px 27px;
        margin-top: 13px;
        font-weight: 700;
        font-size: 26px;
        border-radius: 4px;
        background-color: var(--m-col-3);
      }

      .worker {
        display: flex;
        flex-direction: column;
        padding-top: 111px;
      }

      .box-worker {
        display: flex;
        flex-wrap: wrap;
      }

      .block2 {
        display: flex;
        flex-direction: column;
        flex: 1;
        margin: 27px;
      }

      .block2 img {
        width: 100%;
        border-radius: 50px 10px;
        filter: grayscale(100%);
        transition: 0.5s;
      }

      .block2 p {
        padding: 15px 0;
        margin-bottom: 0rem;
      }

      .block2 h3 {
        font-weight: 700;
        transition: 0.5s;
      }

      .block2:hover img {
        filter: grayscale(0%);
        transition: 0.5s;
      }

      .block2:hover h3 {
        color: var(--m-col-3);
        transition: 0.5s;
      }

      .slider1 {
        padding: 80px 0;
        background-image: linear-gradient(rgba(0, 0, 0, 0.6), rgba(0, 0, 0, 0.6)), url(snapshot/icons_header_6937d1fc8e9599.11363916.jpg);
      }

      .content1 {
        margin: auto;
        padding: 27px;
        width: 100%;
        box-sizing: border-box;
      }

      .block3 {
        display: flex !important;
      }

      .block3 img {
        height: 55px;
        width: 100%;
        object-fit: contain;
        margin: auto;
      }

      .tariff {
        display: flex;
        flex-wrap: wrap;
        color: black;
        padding: 111px 0;
      }

      .tariff-block {
        transition: 0.5s;
        flex: 1;
        text-align: center;
        margin: 15px 27px;
        border: 1px solid grey;
        box-shadow: 5px 5px 18px #9b9696, -5px -5px 18px #a9a9a9;
        background-color: var(--m-col-3);
      }

      .wh-bg {
        background-color: white;
        padding: 27px 0;
        border-radius: 0 0 100px 100px;
      }

      .tariff-block .btn-1, .tariff-block .btn-2, .tariff-block .btn-3, .tariff-block .btn-4 {
        color: black;
        margin: 27px 27px;
        background-color: white;
      }

      .tariff-block .btn-5 {
        margin: 27px 27px;
      }

      .tariff-name {
        margin-bottom: 0rem;
        font-size: 26px;
      }

      .tariff-month {
        color: white;
        margin-bottom: 0rem;
        font-weight: 700;
        font-size: 30px;
        padding: 23px 13px 0;
      }

      .tarif1 {
        color: white;
        border-bottom: 2px solid white;
        margin-bottom: 0rem;
        padding: 23px 13px;
      }

      .tarif1 svg {
        width: 20px;
        padding-top: 3px;
        float: left;
        margin: auto 13px auto 0;
        height: 100%;
      }

      .tarif1 p {
        margin-bottom: 0rem;
      }

      .block-gallery {
        display: flex;
      }

      .title-gallery {
        padding-bottom: 27px;
        text-align: left;
      }

      .title-gallery h2 {
        font-weight: 700;
      }

      .block4 {
        margin-bottom: 27px;
        transition: 0.3s;
      }

      .block4 img {
        width: 100%;
        height: 100%;
        border-radius: 6px;
      }

      .block4:hover {
        transition: 0.3s;
        transform: scale(1.05);
      }

      .block4:hover img {
        box-shadow: 5px 5px 18px black, -5px -5px 18px black;
      }

      .comment {
        display: flex;
        padding: 49px 0;
        flex-direction: row;
      }

      .img-comment {
        flex: 1;
      }

      .img-comment img {
        object-fit: cover;
        width:100%;
        display: block;
        height: 450px;
      }

      .text-comment {
        display: flex;
        flex-direction: column;
      }

      .content2 {
        margin: auto;
        padding: 27px;
        width: 100%;
        max-width: 600px;
        box-sizing: border-box;
      }

      .main-comment {
        font-size: 22px;
      }

      .title-comment h2 {
        padding-bottom: 27px;
      }

      .block5 {
        display: flex;
        flex-direction: column;
        padding: 27px;
        border-radius: 6px;
        background-color: #00000002;
      }

      .img-and-name {
        display: flex;
      }

      .bl {
        width: 100px;
      }

      .bl img {
        width: 100%;
        border-radius: 50%;
      }

      .bl2 {
        height: auto;
        margin: auto 27px;
      }

      .bl2 h4 {
        font-weight: 700;
        color: var(--m-col-3);
      }

      .box {
        margin-top: 111px;
        background-image: linear-gradient(rgba(0, 0, 0, 0.6), rgba(0, 0, 0, 0.6)), url(snapshot/renders_header_6937d1fc8e95c2.25106508.jpg);
      }

      .main-form {
        display: flex;
        padding: 49px 0;
        flex-direction: row;
      }

      .video-and-stats, .forma {
        flex: 1;
      }

      .video-and-stats {
        display: flex;
        flex-direction: column;
        padding: 32px 60px;
      }

      .video-player {
        width: 100%;
        border-radius: 6px;
      }

      .main-stats {
        display: flex;
        padding-top: 100px;
        color: white;
      }

      .main-stats p {
        text-align: center;
      }

      .num {
        font-weight: 700;
        font-size: 26px;
      }

      .forma {
        padding: 27px 49px;
         background-color: #afabab;;
        border-radius: 6px;
      }

      .form-title {
        padding: 32px 0;
      }

      .form-title h2 {
        color: black;
        font-weight: 700;
        padding: 0;
      }

      .input-controlcomponent-section {
              border-radius: 22px;
              border: 0.5px solid #bbb;
              margin-bottom: 15px !important;
              padding: 13px 27px;
            }

            input::placeholder {
              color: black;
            }

            .textarea-controlcomponent-section {
              min-height: 150px;
              border-radius: 22px;
              border: 0.5px solid #bbb;
              padding: 13px 27px;
            }

            textarea::placeholder {
              color: black;
            }

            label {
              color: black;
            }

            .form-check {
              display: flex;
              padding: 23px;
            }

            .form-check label {
              display: block;
              text-align: center;
              padding: 0 13px;
            }

            .form-check a {
              color: black;
            }

            #check-inp {
              width: auto;
              margin: 0;
            }

            .block-form input, textarea {
              margin: 0 auto;
              width: 100%;
            }

      .block-form button {
        color: black;
      }

      .main-foot {
        padding: 49px 0;
        display: flex;
        flex-direction: column;
        background-color: black;
        width: 100%;
        overflow-x: hidden;
      }

      .map {
        padding: 0;
      }

      .cont-foot {
        display: flex;
        padding: 27px 49px;
        background-color: white;
        border-radius: 6px;
      }

      .cont-foot-title {
        height: auto;
        margin: auto 0;
      }

      .cont-foot-title h2 {
        font-weight: 700;
        padding: 0;
        color: var(--m-col-3);
      }

      .cont-foot-title p {
        text-align: center;
      }

      .block7 {
        flex: 1;
        height: auto;
        margin: auto 49px;
      }

      .block7 svg {
        width: 50px;
        height: 50px;
        margin-bottom: 15px;
        color: var(--m-col-3);
      }

      .block7 a {
        text-decoration: none;
        color: black;
      }

      .logo-and-news {
        display: flex;
        flex-direction: row;
        padding-top: 100px;
        padding-bottom: 49px;
      }

      .foot-logo {
        flex: 1;
        color: white;
      }

      .foot-logo p {
        padding-top: 27px;
        margin-bottom: 0rem;
      }

      .foot-menu {
        flex: 1;
      }

      .foot-menu h2 {
        text-align: center;
        color: white;
        padding: 0;
        font-weight: 700;
      }

      .foot-menu nav {
        flex-direction: column;
      }

      .foot-cont h2 {
        color: white;
        padding-bottom: 13px;
        font-weight: 700;
      }

      .newsletter {
        flex: 1;
        height: 100%;
        padding-bottom: 27px;
        color: white;
      }

      .newsletter h4 {
        padding: 0 0 27px;
      }

      .newsletter .input-controlcomponent-section {
        width: 100%;
      }

      .newsletter button {
        margin-top: 27px;
      }

      .footPrivBlok {
        border-top: 1px solid;
        display: flex;
        flex-wrap: wrap;
        justify-content: space-between;
        padding: 27px 0 15px;
      }

      .footPrivBlok a {
        text-decoration: none;
        color: white;
      }

      .empty {
        height: 2px;
        width: 50px;
        margin-bottom: 15px;
        background-color: var(--m-col-3);
      }
      .single-item2 {
        direction: initial;
      }

      @media (max-width: 1200px) {

        .text-comment {
          width: 500px;
        }

      }

      @media (max-width: 991px) {
        .benef-img {
          width: 100%;
        }
        .benef-box {
          width: 100%;
        }
        .head-box {
          background-color: var(--m-col-3);
        }

        .logo-and-menu {
          position: relative;
        }

        .main-menu {
          display: none;
        }

        .burger-menu {
          display: block;
        }

        .burgMain {
          display: none;
        }

        .block-benefit {
          flex-direction: column;
        }

        .benef-img {
          margin: 27px auto;
        }

        .benef-img img {
          width: 100%;
        }

        .main-content {
          flex-direction: column;
        }

        .block2 {
          flex: none;
          margin: 20px 0;
          padding: 10px;
        }

        .tariff {
          flex-direction: column;
        }

        .comment {
          flex-direction: column;
        }

        .text-comment {
          width: 100%;
          margin-top: 49px;
        }

        .main-form {
          flex-direction: column;
        }

        .block7 {
          margin: auto 15px;
        }

        .logo-and-news {
          flex-direction: column;
        }

        .foot-logo {
          width: auto;
          margin: 0 auto;
          margin-bottom: 32px;
          text-align: center;
        }

        .newsletter {
          margin-top: 32px;
          text-align: center;
        }

      }

      @media(max-width: 767px) {

        .hero-box {
          flex-direction: column;
        }

        .img-head {
          order: 1;
          margin: 0 auto 49px;
        }

        .title-head {
          order: 2;
          text-align: center;
        }

        .title-head h1 {
          font-size: 26px;
        }

        .cont-foot {
          flex-direction: column;
        }

        .cont-foot-title {
          width: 100%;
          margin: 0 auto;
        }

        .block7 {
          width: auto;
          margin: 20px auto;
          text-align: center;
        }

        .footPrivBlok {
          flex-direction: column;
        }

        .footPrivBlok a {
          text-align: center;
        }

      }

      @media(max-width: 575px) {
        .img-content img {
          height: auto;
        }

        .title-head h1 {
          font-size: 26px;
        }

        .block1 {
          margin: 20px 5px;
        }

        .img-content {
          width: 100%;
          padding: 0 0 27px;
        }

        .content {
          padding: 10px;
        }

        .content2 {
          padding: 10px;
        }

        .video-and-stats {
          padding: 32px 10px;
        }

        .forma {
          padding: 27px 10px;
        }

        .cont-foot {
          padding: 27px 20px;
        }

        .foot-logo .name {
          font-size: 22px;
        }
      }
    </style>

    
  </head>

  <body>

    <link rel="stylesheet" type="text/css" href="interface/css/cookie.min.css">
<div id="cookie-consent-box"><p>We use cookies to ensure you get the best experience on our website. <a href="cookiePolicy.html">Cookie Policy</a></p><div class="cookie-buttons"><button class="accept-btn">Accept</button><button class="close-btn">Close</button></div></div>
<script src="interface/js/cookie.min.js"></script>

    <header class="container-fluid main-header">
      <div class="container-fluid head-box">
        <div class="headSlid">
          <div class="cross">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-x-square" viewBox="0 0 16 16">
              <path d="M14 1a1 1 0 0 1 1 1v12a1 1 0 0 1-1 1H2a1 1 0 0 1-1-1V2a1 1 0 0 1 1-1zM2 0a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V2a2 2 0 0 0-2-2z"/>
              <path d="M4.646 4.646a.5.5 0 0 1 .708 0L8 7.293l2.646-2.647a.5.5 0 0 1 .708.708L8.707 8l2.647 2.646a.5.5 0 0 1-.708.708L8 8.707l-2.646 2.647a.5.5 0 0 1-.708-.708L7.293 8 4.646 5.354a.5.5 0 0 1 0-.708"/>
            </svg>
          </div>
          <div class="foot-logo">
            <div class="logo-and-name">
              <div class="logo">
                <img src="main.png" alt="" />
              </div>
              <div class="name">Envoguezqy</div>
            </div>
            <p>Envoguezqy is dedicated to providing exceptional home decore services that elevate the ambiance of your living spaces. With a team of skilled designers and craftsmen, we focus on delivering tailored solutions that combine functionality with aesthetic appeal. Our commitment to quality, innovation, and customer satisfaction sets us apart in the home decore industry. Whether you seek modern minimalism or classic elegance, Envoguezqy is your partner in creating inspiring environments that truly feel like home.</p>
          </div>

          
        </div>
        <div class="container">
          <div class="container logo-and-menu">
            <div class="logo-and-name">
              <div class="logo">
                <img src="main.png" alt="" />
              </div>
              <div class="name">Envoguezqy</div>
            </div>

            <div class="main-menu">
              <nav class="main-menu-list">
                <li class="nav-li">
                  <a href="./#home" class="menu-a">Home</a>
                </li>
                <li class="nav-li">
                  <a href="./#benefit" class="menu-a">Our Advantages</a>
                </li>
                
                <li class="nav-li">
                  <a href="./#worker" class="menu-a">Our People</a>
                </li>
                 
                <li class="nav-li">
                  <a href="./#comment" class="menu-a">Comments</a>
                </li>
                
              </nav>
            </div>
            <div class="burger-menu">
              <div class="func" onmousedown="openBurg()">
                <span class="line"></span>
                <span class="line"></span>
                <span class="line"></span>
              </div>
            </div>
            <div class="burgMain">
              <span class="line"></span>
              <span class="line"></span>
              <span class="line"></span>
            </div>
          </div>
        </div>
      </div>
      <div id="hedMenuTwo">
        <nav class="container">
          <a href="./#home" class="menu-a"><li class="nav-li1">Home</li></a>
          <a href="./#benefit" class="menu-a"><li class="nav-li1">Our Advantages</li></a>
          
          <a href="./#worker" class="menu-a"><li class="nav-li1">Our People</li></a>
           
          <a href="./#comment" class="menu-a"><li class="nav-li1-1">Comments</li></a>
          
        </nav>
      </div>

      <div class="content-head">
        <div class="slider single-item" style="direction: initial;">
          <div class="single-item-block1">
            <div class="container hero-box">
              <div class="img-head">
                <img src="snapshot/pictures_gallery_6937d1fc8e9888.77881024.jpg" alt="" />
              </div>
              <div class="title-head">
                <h1>Welcome to Envoguezqy, your trusted partner in home decore. We specialize in transforming your living spaces with elegant and personalized designs that reflect your style and comfort. Explore our expert services and bring your dream home decore to life with us today.</h1>
                
              </div>
            </div>
          </div>
        </div>
      </div>
    </header>
    


<style>
	* {
		padding: 0;
		margin: 0;
	}
	#mainWrapp-imgop--overlay{
		margin: 0px;
		padding: 0px;
		font-family: 'Kumbh Sans', sans-serif;
		width: 100%;
		font-size: 16px;
		padding: 276px 0px;
	}
	.bodyClass1-imgop--overlay{
		background: #f4f9f9;
		color: #ffffff;
	}
	.bodyClass2-imgop--overlay{
		background: #fad586;
		color: #fff;
	}
	.bodyClass3-imgop--overlay{
		background: #fff;
		color: #111;
	}
	.wrapage-block-imgop--overlay{
		background-size: 100%;
		width: 100%;
	}
	.box_main-imgop--overlay{
		width: 100%;
		margin: 0 auto;
		text-align: center;
		display: flex;
		justify-content: center;
		align-self: center;
		align-items: center;
	}
	.box_main-imgop--overlay h2{
		font-size: 24px;
		padding: 0px 0px 25px;
	}
	.box_main-imgop--overlay p{
		font-weight: 500;
		font-size: 18px;
	}
	p{
		margin-bottom: 10px;
	}
	.mainBlock-imgop--overlay{
		text-align: center;
	}
	.mainBlock-imgop--overlay ul{
		text-align: start;
		padding: 20px;
		display: flex;
		flex-direction: column;
		gap: 15px;
	}
	.mainBlock-imgop--overlay ul>li span{
		font-weight: bold;
	}
	.mainBlock-imgop--overlay{
		max-width: 768px;
		margin: 0 auto;
		padding: 40px;
		background: #7b7d008c;
		border-radius: 15px;
	}
	.mainBlock-imgop--overlay .cBlock-imgop--overlay{
		text-align: center;
	}

	.bodyClass3-imgop--overlay .mainBlock-imgop--overlay{
		background: none;
		border-top: 2px solid #fad586;
		border-bottom: 2px solid #fad586;
	}
	.bodyClass2-imgop--overlay .mainBlock-imgop--overlay{
		background: #2D132C;
		color: #fff !important;
		box-shadow: 0px 0px 15px #2D132C;
	}
	.bodyClass2-imgop--overlay .mainBlock-imgop--overlay p{
		color: #fff !important;
	}
	.bodyClass1-imgop--overlay .mainBlock-imgop--overlay{
		background: #021324;
		color: #ffffff;
		border-left: 1px solid #0F3460;
	}
	.bodyClass1-imgop--overlay .mainBlock-imgop--overlay p{
		color: #ffffff !important;
	}
	.order-imgop--overlay{
		font-size: 21px !important;
	}

	  @media screen and (max-width: 639px) {
		  .box_main-imgop--overlay p{
			padding: 0px 15px;
		  }
		  .box_main-imgop--overlay h2{
			  padding: 0px 10px 15px;
		  }
		.mainBlock-imgop--overlay{
			padding: 15px;
		}


	}
	@media screen and (max-width: 480px) {
		#mainWrapp-imgop--overlay{
			height: 100%;
		}
	}
</style>
<div class="bodyClass3-imgop--overlay" id="mainWrapp-imgop--overlay">


	<div class="wrapage-block-imgop--overlay">
		<div class="box_main-imgop--overlay">
			<div class="mainBlock-imgop--overlay">
				<p>Greetings and welcome to our vibrant community!</p>
<p>What Comes Next?</p>
<p>You're on the verge of receiving a verification email. Please take a moment to inspect your inbox (and peek into the 'Spam' or 'Junk' folders should it seem missing).</p>
<p>Our forthcoming newsletters will be brimming with the freshest updates, special deals, upcoming events, and member-only exclusives.</p>
<p>Should queries or insights arise, we're only a message away. Your input is highly valued and always welcomed.</p>
<p>A Helpful Hint:</p>
<p>Consider adding our email to your contacts; this ensures our future communications grace your inbox directly, bypassing the 'Spam' or 'Promotions' folders.<br>
We're thrilled to count you among us! Brace for a trove of engaging and beneficial content ahead.</p>
<p class="cBlock-imgop--overlay">With our warmest regards!</p>
			</div>
		</div>
	</div>


</div>



    <footer class="container-fluid main-foot">

      <div class="container foot">
        
        <div class="logo-and-news">
          <div class="foot-logo">
            <div class="logo-and-name">
              <div class="logo">
                <img src="main.png" alt="" />
              </div>
              <div class="name">Envoguezqy</div>
            </div>
            <p>Envoguezqy is dedicated to providing exceptional home decore services that elevate the ambiance of your living spaces. With a team of skilled designers and craftsmen, we focus on delivering tailored solutions that combine functionality with aesthetic appeal. Our commitment to quality, innovation, and customer satisfaction sets us apart in the home decore industry. Whether you seek modern minimalism or classic elegance, Envoguezqy is your partner in creating inspiring environments that truly feel like home.</p>
          </div>

          <div class="foot-menu">
            <h2>Menu</h2>
            <nav class="main-menu-list">
              <li class="nav-li">
                <a href="./#home" class="menu-a">Home</a>
              </li>
              <li class="nav-li">
                <a href="./#benefit" class="menu-a">Our Advantages</a>
              </li>
              
              <li class="nav-li">
                <a href="./#worker" class="menu-a">Our People</a>
              </li>
               
              <li class="nav-li">
                <a href="./#comment" class="menu-a">Comments</a>
              </li>
              
            </nav>
          </div>

          <div class="newsletter">
            <h4>Newsletter 10% discount</h4>
             <form method="post" action="{thx-page-newsletter}">
              <input type="email" class="input-controlcomponent-section" placeholder="Mailing address" required/>
              <button  type="submit" class="btn-3">
                I want to subscribe
              </button>
            </form>
          </div>
        </div>
        <div class="container footPrivBlok">
          <a href="privacy.html">Privacy policy</a>
          <a href="terms-of-service.html">Terms & Conditions</a>
          <a href="disclaimer.html">Disclaimer</a>
        </div>
      </div>
    </footer>

    <script>
      let clickCount = 0;

      function openBurg() {
        clickCount++;

        if (clickCount % 2 === 0) {
          document.getElementById('hedMenuTwo').style.display = 'none';
        } else {
          document.getElementById('hedMenuTwo').style.display = 'block';
        }
      }

      window.addEventListener('resize', function () {
        document.getElementById('hedMenuTwo').style.display = 'none';

        clickCount = 0;
      });
    </script>

    
    <script>
        document.querySelector('.burgMain').addEventListener('click', function () {
          document.querySelector('.headSlid').style.display = 'block';
          document.querySelector('.headSlid').style.transition = 'opacity 0.8s';
          document.querySelector('.headSlid').style.opacity = '1';
      });

      document.querySelector('.cross').addEventListener('click', function () {
          let sidebar = document.querySelector('.headSlid');
          sidebar.style.transition = 'opacity 0.8s';
          sidebar.style.opacity = '0';
          setTimeout(() => {
              sidebar.style.display = 'none';
          }, 800);
      });
    </script>

    

</body>
</html>
