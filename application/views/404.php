<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="robots" content="noindex, nofollow">
<title><?php echo isset($mtitle) ? htmlspecialchars($mtitle, ENT_QUOTES, 'UTF-8') : '404 Page Not Found - Insuraa'; ?></title>
<link href="<?php echo base_url(); ?>assets/website/css/manrope-font.css" rel="stylesheet">

<style type="text/css">
* {
  -webkit-box-sizing: border-box;
          box-sizing: border-box;
}

body {
  padding: 0;
  margin: 0;
  font-family: var(--font-sans, "Manrope", "Manrope Fallback", sans-serif);
  -webkit-font-smoothing: antialiased;
}

#notfound {
  position: relative;
  height: 100vh;
  min-height: 500px;
}

#notfound .notfound {
  position: absolute;
  left: 50%;
  top: 50%;
  -webkit-transform: translate(-50%, -50%);
      -ms-transform: translate(-50%, -50%);
          transform: translate(-50%, -50%);
}

.notfound {
  max-width: 520px;
  width: 100%;
  line-height: 1.4;
}

.notfound>div:first-child {
  padding-left: 200px;
  padding-top: 12px;
  height: 170px;
  margin-bottom: 20px;
}

.notfound .notfound-404 {
  position: absolute;
  left: 0;
  top: 0;
  width: 170px;
  height: 170px;
  background: #f44336;
  border-radius: 7px;
  -webkit-box-shadow: 0px 0px 0px 10px #f44336 inset, 0px 0px 0px 20px #fff inset;
          box-shadow: 0px 0px 0px 10px #f44336 inset, 0px 0px 0px 20px #fff inset;
}

.notfound .notfound-404 h1 {
  font-family: var(--font-sans, "Manrope", "Manrope Fallback", sans-serif);
  font-weight: 800;
  color: #fff;
  font-size: 92px;
  margin: 0px;
  position: absolute;
  left: 50%;
  top: 50%;
  -webkit-transform: translate(-50%, -50%);
      -ms-transform: translate(-50%, -50%);
          transform: translate(-50%, -50%);
  display: inline-block;
  height: 60px;
  line-height: 60px;
}

.notfound h2 {
  font-family: var(--font-sans, "Manrope", "Manrope Fallback", sans-serif);
  font-size: 56px;
  color: #f44336;
  font-weight: 800;
  text-transform: uppercase;
  margin: 0px;
  line-height: 1.1;
}

.notfound p {
  font-family: var(--font-sans, "Manrope", "Manrope Fallback", sans-serif);
  font-size: 16px;
  font-weight: 500;
  color: #f44336;
  margin-top: 5px;
  font-weight: bold;
}

.notfound a {
  font-family: var(--font-sans, "Manrope", "Manrope Fallback", sans-serif);
  color: #f44336;
  font-weight: 700;
  text-decoration: underline;
}

@media only screen and (max-width: 480px) {
  .notfound {
    padding-left: 15px;
    padding-right: 15px;
  }
  .notfound>div:first-child {
    padding: 0px;
    height: auto;
  }
  .notfound .notfound-404 {
    position: relative;
    margin-bottom: 15px;
  }
  .notfound h2 {
    font-size: 42px;
  }
}
</style>
</head>
<body>
<div id="notfound">
<div class="notfound">
	<div>
		<div class="notfound-404">
			<h1>!</h1>
		</div>
		<h2>Error<br>404</h2>
	</div>
	<p>The page you are looking for might have been removed had its name changed or is temporarily unavailable.</p>
	<p><a href="<?php echo base_url(); ?>">Go to Homepage</a></p>
</div>
</div>
</body>
</html>
