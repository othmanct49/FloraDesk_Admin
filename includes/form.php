  <dialog id="plant-dialog" aria-labelledby="plant-dialog-title"
          class="m-auto max-h-[calc(100vh-2rem)] w-[min(100%-2rem,520px)] rounded rounded-[20px] border  bg-white p-6 text-ink backdrop:bg-white/75">
    <form  method="POST"  id="plant-form" method="dialog" novalidate class="flex flex-col gap-3">

      <!-- Titre + fermer -->
      <div class="mb-1 flex items-center justify-between">
        <h2 id="plant-dialog-title" class="font-serif text-[1.375rem]">Nouvelle plante</h2>
        <button type="button" id="btn-close-dialog" class="btn-icon" aria-label="Fermer la fenêtre">
          <i class="ti ti-x" aria-hidden="true"></i>
        </button>
      </div>

      <!-- id -->
      <input type="hidden" id="plant-id" name="id">

      <!-- name -->
      <div class="form-field flex flex-col gap-1">
        <label for="plant-name" class="form-label">Nom commun <span class="text-danger" aria-hidden="true">*</span></label>
        <input type="text" id="plant-name" name="name" required aria-describedby="plant-name-error" placeholder="Romarin" class="form-input">
        <p id="plant-name-error" class="form-error"></p>
      </div>

      <!-- scientificName -->
      <div class="form-field flex flex-col gap-1">
        <label for="plant-latin" class="form-label">Nom scientifique</label>
        <input type="text" id="plant-scientificName" name="scientificName" aria-describedby="plant-latin-error" placeholder="Salvia rosmarinus" class="form-input">
        <p id="plant-scientificName-error" class="form-error"></p>
      </div>

      <!-- category -->
      <div class="form-field flex flex-col gap-1">
        <label for="plant-category" class="form-label">Catégorie <span class="text-danger" aria-hidden="true">*</span></label>
        <select id="plant-category" name="category" required aria-describedby="plant-category-error" class="form-input">
          <option value="">Choisir…</option>
          <option>Plante d'intérieur</option>
          <option>Aromatique</option>
          <option>Arbre fruitier</option>
          <option>Succulente</option>
          <option>Plante ornementale</option>
        </select>
        <p id="plant-category-error" class="form-error"></p>
      </div>

      <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
        <!-- exposition -->
        <div class="form-field flex flex-col gap-1">
          <label for="plant-exposition" class="form-label">Exposition <span class="text-danger" aria-hidden="true">*</span></label>
          <select id="plant-exposition" name="exposition" required aria-describedby="plant-exposition-error" class="form-input">
            <option value="">Choisir…</option>
            <option>Plein soleil</option>
            <option>Mi-ombre</option>
            <option>Ombre</option>
            <option>Lumière indirecte</option>
          </select>
          <p id="plant-exposition-error" class="form-error"></p>
        </div>

        <!-- watering -->
        <div class="form-field flex flex-col gap-1">
          <label for="plant-watering" class="form-label">Arrosage <span class="text-danger" aria-hidden="true">*</span></label>
          <select id="plant-watering" name="watering" required aria-describedby="plant-watering-error" class="form-input">
            <option value="">Choisir…</option>
            <option>Faible</option>
            <option>Modéré</option>
            <option>Fréquent</option>
          </select>
          <p id="plant-watering-error" class="form-error"></p>
        </div>
      </div>

      <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
        <!-- quantity -->
        <div class="form-field flex flex-col gap-1">
          <label for="plant-qty" class="form-label">Quantité <span class="text-danger" aria-hidden="true">*</span></label>
          <input type="text" inputmode="numeric" id="plant-qty" name="quantity" required aria-describedby="plant-qty-error" placeholder="20" class="form-input">
          <p id="plant-qty-error" class="form-error"></p>
        </div>

        <!-- price -->
        <div class="form-field flex flex-col gap-1">
          <label for="plant-price" class="form-label">Prix unitaire (DH) <span class="text-danger" aria-hidden="true">*</span></label>
          <input type="text" inputmode="decimal" id="plant-price" name="price" required aria-describedby="plant-price-error" placeholder="35.50" class="form-input">
          <p id="plant-price-error" class="form-error"></p>
        </div>
      </div>

      <!-- image -->
      <div class="form-field flex flex-col gap-1">
        <label for="plant-image" class="form-label">URL de l'image <span class="text-ink-muted">(optionnel)</span></label>
        <input type="url" id="plant-image" name="image" aria-describedby="plant-image-error" placeholder="https://exemple.com/romarin.jpg" class="form-input">
        <p id="plant-image-error" class="form-error"></p>
      </div>

      <p class="text-xs text-ink-muted"><span aria-hidden="true">*</span> Champs obligatoires</p>

      <!-- Boutons -->
      <div class="mt-3 flex justify-end gap-2">
        <button type="button" id="btn-cancel-dialog" class="btn btn-secondary  ">Annuler</button>
        <button type="submit" data-id="submit-plant"  id="submitBtn" disabled class="btn btn-primary  disabled:cursor-not-allowed disabled:opacity-50">Enregistrer</button>
      </div>
    </form>
  </dialog>