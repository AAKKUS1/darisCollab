<!doctype html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link
      href="https://cdn.jsdelivr.net/npm/remixicon@3.5.0/fonts/remixicon.css"
      rel="stylesheet"
    />
    <link rel="stylesheet" href="/style.css" />
    <title>Inscription</title>
  </head>
  <body>
    <header class="header">
      <h1 class="header__title">HotelManager</h1>
      <nav class="nav">
        <button class="nav__menu-btn">
          <i class="ri-menu-line"></i>
        </button>
        <ul class="nav__list">
          <li><a href="#" class="nav__link">Clients</a></li>
          <li><a href="#" class="nav__link">Chambres</a></li>
          <li><a href="#" class="nav__link">Piscine</a></li>
          <li><a href="#" class="nav__link">Salles</a></li>
          <li><a href="#" class="nav__link">Restaurant</a></li>
          <li><a href="#" class="nav__link">Bar</a></li>
        </ul>
      </nav>
    </header>
    <main class="main">
      <form class="form">
        <div class="form__group">
          <label for="name" class="form__label">Nom</label>
          <input name="name" type="text" class="form__input" />
        </div>
        <div class="form__group">
          <label for="email" class="form__label">Email</label>
          <input name="email" type="email" class="form__input" />
        </div>
        <div class="form__group">
          <label for="password" class="form__label">Mot de passe</label>
          <input name="password" type="password" class="form__input" />
        </div>
        <button type="submit" class="form__btn">S'inscrire</button>
      </form>
    </main>
  </body>
</html>