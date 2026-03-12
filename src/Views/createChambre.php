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
      <form action="#" method="post">
        <div class="form-group">
          <label for="name">Nom:</label>
          <input type="text" id="name" name="name" maxlength="50" required />
        </div>

        <div class="form-group">
          <label for="description">Description:</label>
          <textarea id="description" name="description"></textarea>
        </div>

        <div class="form-group">
          <label for="options">Options:</label>
          <div>
            <input type="checkbox" name="options" value="baignoire" />
            <label for="coding">Baignoire</label>
          </div>
          <div>
            <input type="checkbox" name="options" value="roomService" />
            <label for="music">Room Service</label>
          </div>
          <div>
            <input type="checkbox" name="options" value="miniBar" />
            <label for="music">Mini-Bar</label>
          </div>
          <div>
            <input type="checkbox" name="options" value="projecteur" />
            <label for="music">Projecteur</label>
          </div>
        </div>

        <div class="form-group">
          <label for="prix">Prix:</label>
          <input
            type="number"
            id="prix"
            name="prix"
            step="0.01"
            min="0"
            max="9999999999"
            required
          />
        </div>

        <div class="form-group">
          <label for="categorie">Catégorie:</label>

          <select name="categorie">
            <option value="">--Veuillez choisir une option--</option>
            <option value="1personne">1 personne</option>
            <option value="2personnes">2 personnes</option>
            <option value="2personnes-2lits">2 personnes / 2 lits</option>
            <option value="3personnes">3 personnes</option>
          </select>
        </div>

        <button type="submit">Enregistrer</button>
      </form>
    </main>
  </body>
</html>
