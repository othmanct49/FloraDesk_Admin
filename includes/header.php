<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="FloraDesk : gestion de l'inventaire et météo de la pépinière.">
  <title>FloraDesk · Registre de la pépinière</title>

  <!-- Polices -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Fraunces:ital,opsz,wght@0,9..144,400;0,9..144,500;1,9..144,400&family=Inter:wght@400;500&display=swap" rel="stylesheet">

  <!-- Icônes -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@3.19.0/dist/tabler-icons.min.css">

  <!-- CSS -->
  <link rel="stylesheet" href="/css/output.css">
</head>

<body class="flex min-h-screen flex-col">

  <!-- Lien d'évitement -->
  <a href="#inventaire"
     class="sr-only rounded-lg bg-leaf-800 px-4 py-2 text-white focus:not-sr-only focus:absolute focus:top-2 focus:left-4 focus:z-50">
    Aller à l'inventaire
  </a>


  <!-- ========== MÉTÉO ========== -->
  <section id="weather" data-weather="heat" aria-label="Météo de la pépinière"
           class="group/weather bg-leaf-900 text-[0.8125rem] text-leaf-200">
    <div class="mx-auto flex max-w-6xl flex-wrap items-center gap-3 px-4 py-3 md:px-6">

      <!-- Choix de la ville -->
      <form id="weather-form" role="search" aria-label="Choisir une ville"
            class="flex w-full items-center gap-2 md:w-auto">

        <label class="flex min-h-9 items-center gap-2 rounded-lg bg-leaf-800 px-3 focus-within:ring-2 focus-within:ring-leaf-300">
          <i class="ti ti-map-pin" aria-hidden="true"></i>
          <span class="sr-only">Ville de la pépinière</span>
          <select id="city-select" name="city" class="bg-transparent text-leaf-50 outline-none">
            <option value="Rabat">Rabat</option>
            <option value="Casablanca">Casablanca</option>
            <option value="Agadir" selected>Agadir</option>
            <option value="Marrakech">Marrakech</option>
            <option value="Meknès">Meknès</option>
            <option value="Safi">Safi</option>
            <option value="Youssoufia">Youssoufia</option>
            <option value="Nador">Nador</option>
          </select>
        </label>

        <label class="flex min-h-9 flex-1 items-center gap-2 rounded-lg border border-leaf-700 px-3 focus-within:ring-2 focus-within:ring-leaf-300 md:w-44 md:flex-none">
          <i class="ti ti-search" aria-hidden="true"></i>
          <span class="sr-only">Rechercher une autre ville</span>
          <input type="search" id="city-input" name="cityQuery" placeholder="Autre ville…" autocomplete="off"
                 class="w-full min-w-0 bg-transparent text-leaf-50 outline-none placeholder:text-leaf-300">
        </label>

        <button type="submit" aria-label="Afficher la météo de cette ville"
                class="inline-flex min-h-9 cursor-pointer items-center rounded-lg border border-leaf-700 px-3 hover:bg-leaf-800">
          <i class="ti ti-arrow-right" aria-hidden="true"></i>
        </button>
      </form>

      <!-- Données météo -->
      <div id="weather-data" aria-live="polite"
           class="flex w-full flex-wrap items-center gap-x-4 gap-y-2 tabular-nums md:w-auto md:flex-1">

        <span class="inline-flex items-center gap-1 text-leaf-50">
          <i class="ti ti-temperature text-base text-leaf-300" aria-hidden="true"></i>
          <span class="sr-only">Température :</span>
          <span id="weather-temp">....</span>°C
        </span>
        <span class="inline-flex items-center gap-1 text-leaf-50">
          <i class="ti ti-wind text-base text-leaf-300" aria-hidden="true"></i>
          <span class="sr-only">Vent :</span>
          <span id="weather-wind"> ....</span> km/h
        </span>
        <span class="inline-flex items-center gap-1 text-leaf-50">
          <i class="ti ti-umbrella text-base text-leaf-300" aria-hidden="true"></i>
          <span class="sr-only">Précipitations :</span>
          <span id="weather-rain">....</span> mm
        </span>

        <!-- Conseil -->
        <p id="weather-advice"
           class="w-full rounded-full bg-leaf-800 px-3 py-1 text-leaf-50 md:ml-auto md:w-auto
                  group-data-[weather=heat]/weather:bg-heat group-data-[weather=heat]/weather:text-heat-ink
                  group-data-[weather=rain]/weather:bg-rain group-data-[weather=rain]/weather:text-rain-ink
                  group-data-[weather=cold]/weather:bg-cold group-data-[weather=cold]/weather:text-rain-ink">
          Forte chaleur : surveiller l'hydratation
        </p>
      </div>

      

      <!-- Erreur météo -->
      <p id="weather-error" role="alert" hidden
         class="flex w-full items-center gap-2 rounded-lg bg-danger-bg px-3 py-1 text-danger">
        <i class="ti ti-cloud-off" aria-hidden="true"></i>
        <span id="weather-error-text">Ville introuvable. Vérifiez l'orthographe.</span>
      </p>
    </div>
  </section>