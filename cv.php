<?php
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Générateur de CV</title>

  <!-- Bootstrap -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

  <link rel="stylesheet" href="style.css">
</head>

<body class="bg-light">

<div class="container my-4">
  <div class="row g-3">

   <!--  formulaire  -->
  <form id="cvForm" class="col-md-4 bg-white border rounded shadow-sm p-3" action="export.php" method="POST">

    <h4 class="text-primary">Informations générales</h4>

   <label>Nom</label>
     <input type="text" id="nom" name="nom" class="form-control mb-2">

   <label>Prénom</label>
   <input type="text" id="prenom" name="prenom" class="form-control mb-2">

   <label>Titre professionnel</label>
   <input type="text" id="titre" name="titre" class="form-control mb-2">

  <label>Email</label>
    <input type="email" id="email" name="email" class="form-control mb-2">

  <label>Téléphone</label>
     <input type="text" id="tel" name="tel" class="form-control mb-2">

     <label>Résumé professionnel</label>
    <textarea id="description" name="description" class="form-control mb-3"></textarea>

      <hr>

      <!--  compitence  -->
      <h5>Compétences</h5>
      <div id="skillsContainer">
        <input type="text" name="skills[]" class="form-control mb-2" placeholder="Compétence">
      </div>
      <button type="button" class="btn btn-sm btn-primary mb-3" onclick="addSkill()">
        Ajouter une compétence
      </button>

      <hr>

      <!-- expéreiance -->
      <h5>Expériences</h5>
      <div id="experiencesContainer">
        <input type="text" name="experience_titre[]" class="form-control mb-2" placeholder="Poste / Entreprise">

        <div class="d-flex gap-2 mb-2">
          <input type="date" name="experience_debut[]" class="form-control">
          <input type="date" name="experience_fin[]" class="form-control">
        </div>

        <textarea name="experience_desc[]" class="form-control mb-3"
          placeholder="Description de l'expérience"></textarea>
      </div>

      <button type="button" class="btn btn-sm btn-warning mb-3" onclick="addExperience()">
         Ajouter une expérience
      </button>

      <hr>

      <!-- formations -->
      <h5>Formations</h5>
      <div id="formationsContainer">
        <input type="text" name="formation_titre[]" class="form-control mb-2"
          placeholder="Diplôme">

        <div class="d-flex gap-2 mb-3">
          <input type="date" name="formation_debut[]" class="form-control">
          <input type="date" name="formation_fin[]" class="form-control">
        </div>
      </div>

      <button type="button" class="btn btn-sm btn-info mb-3" onclick="addFormation()">
        Ajouter une formation
      </button>

      <hr>

      <!-- langue-->
      <h5>Langues</h5>
      <div id="languesContainer">
        <div class="d-flex gap-2 mb-2">
          <input type="text" name="langue[]" class="form-control" placeholder="Langue">
          <select name="niveau[]" class="form-select">
            <option value="">Niveau</option>
            <option>moyenne</option><option> bien</option>
            <option>couramment</option><option>tré bien</option>
            <option>maternelle</option><option>C2</option>
          </select>
        </div>
      </div>

      <button type="button" class="btn btn-sm btn-secondary mb-3" onclick="addLangue()">
        Ajouter une langue
      </button>

      <hr>

      <!-- centre d'interet-->
      <h5>Centres d’intérêt</h5>
      <textarea id="interets" name="interets" class="form-control mb-3"></textarea>

      <button type="submit" class="btn btn-success w-100">
       Télécharger moi en PDF
      </button>

    </form>

    <!-- priviow de cv-->
    <div class="col-md-8">
      <div class="cv">

        <div class="left">
          <h3>Contact</h3>
          <p>Email : <span id="p_email"></span></p>
          <p>Téléphone : <span id="p_tel"></span></p>

          <h3>Compétences</h3>
          <ul id="previewSkills"></ul>

          <h3>Langues</h3>
          <ul id="previewLangues"></ul>

          <h3>Centres d’intérêt</h3>
          <p id="previewInterets"></p>
        </div>

        <div class="right">
          <h2>
            <span id="p_prenom"></span>
            <span id="p_nom"></span>
          </h2>

          <p id="p_titre"></p>

          <h3>Profil</h3>
          <p id="p_description"></p>

          <h3>Expériences</h3>
          <div id="previewExperiences"></div>

          <h3>Formations</h3>
          <div id="previewFormations"></div>
        </div>

      </div>
    </div>

  </div>
</div>

<script src="script.js"></script>
</body>
</html>