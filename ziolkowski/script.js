const zadanie = document.querySelector('#zadanie')
const przycisk = document.querySelector('#przycisk')
const lista = document.querySelector('#lista')
const liczbaWszystkich = document.querySelector('#liczba-wszystkich')
const liczbaWykonanych = document.querySelector('#liczba-wykonanych')
const liczbaNiewykonanych = document.querySelector('#liczba-niewykonanych')

function aktualizujStatystyki() {
    const zadania = lista.querySelectorAll('li')
    const wykonane = lista.querySelectorAll('li.wykonane').length

    liczbaWszystkich.textContent = zadania.length
    liczbaWykonanych.textContent = wykonane
    liczbaNiewykonanych.textContent = zadania.length - wykonane
}

przycisk.addEventListener('click', () =>{
    const wartosc = zadanie.value
    if (!wartosc.trim()) return

    const element = document.createElement('li')
    const checkbox = document.createElement('input')
    const usuwanie = document.createElement('button')

    checkbox.type = 'checkbox'
    element.innerText = wartosc
    usuwanie.textContent = 'Usun'
    usuwanie.type = 'button'
    usuwanie.className = 'usun-zadanie'

    lista.appendChild(element)
    element.appendChild(checkbox)
    element.appendChild(usuwanie)

    usuwanie.addEventListener('click', (event) => {
        event.stopPropagation()
        element.remove()
        aktualizujStatystyki()
    })

    checkbox.addEventListener('change', () => {
        element.classList.toggle('wykonane', checkbox.checked)
        element.classList.toggle('kreska', checkbox.checked)
        aktualizujStatystyki()
    })

    zadanie.value = ''
    aktualizujStatystyki()
})

const list = document.getElementById("lista");

list.addEventListener("click", (przekreslenie) => {
  if (przekreslenie.target.closest("button")) return

  const item = przekreslenie.target.closest("li");
  if (!item) return;

  if (przekreslenie.target.tagName !== 'INPUT') {
      const checkbox = item.querySelector('input[type="checkbox"]')
      checkbox.checked = !checkbox.checked
      checkbox.dispatchEvent(new Event('change'))
  }
});

aktualizujStatystyki()