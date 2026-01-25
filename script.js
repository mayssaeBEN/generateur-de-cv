/**
 hada js kayhdad privew moabachara wkaywjdha li irsale
 **/

// Écouteur principal : se déclenche à chaque saisie dans le formulaire
document.getElementById('cvForm').addEventListener('input', function() {
    
    // --- kol haja dafnaha aw mshna aw bhad commennde kathdad ---
 document.getElementById('p_nom').innerText = document.getElementById('nom').value.toUpperCase();
document.getElementById('p_prenom').innerText = document.getElementById('prenom').value;
    document.getElementById('p_titre').innerText = document.getElementById('titre').value;
    document.getElementById('p_email').innerText = document.getElementById('email').value;
    document.getElementById('p_tel').innerText = document.getElementById('tel').value;
    document.getElementById('p_description').innerText = document.getElementById('description').value;
    document.getElementById('previewInterets').innerText = document.getElementById('interets').value;

    // --- kanchodo 9iyame inpute w kanhtohom mochara f priview ---

    updateList('skills[]', 'previewSkills');
    updateList('langue[]', 'previewLangues', 'niveau[]');
    
    // kan3yto l had boucle li ana fihom tawarikh  (Expériences et Formations)
    updateComplexPreview('experiencesContainer', 'previewExperiences', 'experience');
    updateComplexPreview('formationsContainer', 'previewFormations', 'formation');
});

/**
 * kanwaf9o listat basita  (ul/li)
 */
function updateList(inputName, previewId, secondaryInputName = null) {
 const inputs = document.getElementsByName(inputName);
 const secondaryInputs = secondaryInputName ? document.getElementsByName(secondaryInputName) : null;
 const preview = document.getElementById(previewId);
    preview.innerHTML = ''; 

 inputs.forEach((input, index) => {
    if (input.value.trim() !== '') {
      const li = document.createElement('li');
     let content = input.value;
      // kandifo niveaux li 3dna f logha
     if (secondaryInputs && secondaryInputs[index].value) {
      content += ` (${secondaryInputs[index].value})`;
      }
     li.textContent = content;
      preview.appendChild(li);
        }
    });
}

function addSkill() {
    const container = document.getElementById('skillsContainer');
    const input = document.createElement('input');
    input.type = 'text';
    input.name = 'skills[]';
    input.className = 'form-control mb-2';
    input.placeholder = 'Ex: PHP, JavaScript...';
    container.appendChild(input);
}

function addExperience() {
    const container = document.getElementById('experiencesContainer');
    const div = document.createElement('div');
    div.className = 'border-top pt-2 mt-2 experience-block';
    div.innerHTML = `
        <input type="text" name="experience_titre[]" class="form-control mb-2" placeholder="Poste / Entreprise">
        <div class="d-flex gap-2 mb-2">
            <input type="date" name="experience_debut[]" class="form-control">
            <input type="date" name="experience_fin[]" class="form-control">
        </div>
        <textarea name="experience_desc[]" class="form-control mb-3" placeholder="Description des missions"></textarea>
    `;
    container.appendChild(div);
}
document.getElementById('cvForm').onsubmit = function(e) {
    this.action = 'export.php';
    this.method = 'POST';
};