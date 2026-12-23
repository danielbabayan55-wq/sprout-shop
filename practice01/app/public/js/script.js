
const topBar = document.querySelector('.top-bar')

window.addEventListener('scroll', () => {
    if (window.scrollY > 50) {
        topBar.style.backgroundColor = '#B85D19'
    }
    else {
        topBar.style.backgroundColor = '#5C693B'
    }

})

const mainImg = document.getElementById('main-product-img')

const thumbs = document.querySelectorAll('.product-thumbs img')

if (mainImg && thumbs.length > 0) {
    thumbs.forEach((thumb) => {
        thumb.addEventListener('click', () => {
            mainImg.src = thumb.src

            thumbs.forEach((item) => item.classList.remove('active'))

            thumb.classList.add('active')
        })
    })

}

const track = document.querySelector('.slider-track')

const prevBtn = document.querySelector('.slider-prev')

const nextBtn = document.querySelector('.slider-next')

if (track && prevBtn && nextBtn) {
    const dots = document.querySelectorAll('.slider-dots span')
    track.addEventListener('scroll', () => {
        const index = Math.round(track.scrollLeft / 300)
        dots.forEach((dot) => dot.classList.remove('active'))
        if (dots[index]){
            dots[index].classList.add('active')
        }
    })
    nextBtn.addEventListener('click', () => {
        track.scrollLeft += 300
    })

    prevBtn.addEventListener('click', () => {
        track.scrollLeft -= 300
    })
}

const qtyBoxes = document.querySelectorAll('.qty-box')

qtyBoxes.forEach((box) => {

    
    const countSpan = box.children[1]

    let count = 1
    const minusBtn = box.firstElementChild
    minusBtn.addEventListener('click', () => {
        if (count > 1) {
            count--
        }
        countSpan.textContent = count
        const qtyInput = document.getElementById('product-qty-input')
if (qtyInput) qtyInput.value = count
    })
    const plusBtn = box.lastElementChild
   plusBtn.addEventListener('click', () => {
        count++
        countSpan.textContent = count

        const qtyInput = document.getElementById('product-qty-input')
if (qtyInput) qtyInput.value = count
    })
})

document.querySelectorAll('.cart-item input[type="number"]').forEach((input) => {
    input.addEventListener('change', () => {
        const form = input.closest('form')
        fetch(form.action, { method: 'POST', body: new FormData(form) })

        let total = 0
        let totalQty = 0
        document.querySelectorAll('.cart-item input[type="number"]').forEach((el) => {
            const qty = Math.max(1, Number(el.value))
            const price = Number(el.dataset.price)
            el.closest('.cart-item').querySelector('p').textContent = '$' + (price * qty).toFixed(2)
            total += price * qty
            totalQty += qty
        })

        document.querySelector('.cart-subtotal').textContent = '$' + total.toFixed(2)
        document.querySelector('.cart-total').textContent = '$' + total.toFixed(2)
        const badge = document.querySelector('.cart-count')
        if (badge) badge.textContent = totalQty
    })
})

document.querySelectorAll('.toggle-password').forEach((btn) =>{
    btn.addEventListener('click', () => {
        const input = btn.previousElementSibling
        input.type = input.type === 'password' ? 'text' : 'password'
    })
})

document.querySelectorAll('.color-dot').forEach((dot) => {
    dot.addEventListener('click', () => {
        document.querySelectorAll('.color-dot').forEach((d) => {
             d.classList.remove('active')
        })
        dot.classList.add('active')
        const mainImg = document.querySelector('.product-gallery > picture img')
        if(dot.dataset.img && mainImg){
            mainImg.src = dot.dataset.img
        }
       const colorName = document.getElementById('color-name')
       if(colorName && dot.dataset.color){
        colorName.textContent = dot.dataset.color
       }
        const thumbsBox = document.querySelector('.product-thumbs')
if (thumbsBox) thumbsBox.style.display = dot.dataset.first ? 'flex' : 'none'
    })
})

let maxPrice = 120
let selectedColor = ''
function applyFilters() {
     let visibleCount = 0
     document.querySelectorAll('.product-grid').forEach((card) => {
const cardColor = (card.dataset.color || '').toLowerCase();

        const matchColor = !selectedColor || cardColor.includes(selectedColor.toLowerCase())
        const matchPrice = Number(card.dataset.price) <= maxPrice
    if (matchColor && matchPrice) {
            card.style.display = ''
            visibleCount++
        } else {
            card.style.display = 'none'
        }
     })
    

    document.querySelectorAll('.products-count').forEach((count) => {
    count.textContent = visibleCount + ' products'
})

const box = document.getElementById('active-filters')
    if (box) {
        box.innerHTML = ''
        if (maxPrice < 120) {
            box.innerHTML += `<button type="button" id="reset-price">$11 - $${maxPrice} ×</button>`
        }
        if (selectedColor) {
            box.innerHTML += `<button type="button" id="reset-color">${selectedColor} ×</button>`
        }
        if (maxPrice < 120 || selectedColor) {
            box.innerHTML += `<button type="button" id="reset-all">Clear All</button>`
        }

        const resetPrice = document.getElementById('reset-price')
        if (resetPrice) resetPrice.onclick = () => { maxPrice = 120; applyFilters() }

        const resetColor = document.getElementById('reset-color')
        if (resetColor) resetColor.onclick = () => { selectedColor = ''; applyFilters() }

        const resetAll = document.getElementById('reset-all')
        if (resetAll) resetAll.onclick = () => { maxPrice = 120; selectedColor = ''; applyFilters() }
    }

}
document.querySelectorAll('#price-filter').forEach((fil) => {
    fil.addEventListener('input', () => {
         maxPrice = Number(fil.value)
        const filter = document.getElementById('price-val')
        filter.textContent = '$' + maxPrice
        applyFilters()
        })

    })

    
document.querySelectorAll('.filter-color').forEach((btn) => {
    btn.addEventListener('click', () => {
        selectedColor = (btn.dataset.color || '').trim()
        applyFilters()
    })
})

const loggedEl = document.getElementById('loggedChart')
if (loggedEl) {
    const value = Number(loggedEl.dataset.value)
    new Chart(loggedEl, {
        type: 'doughnut',
        data: { datasets: [{ data: [value, 100 - value], backgroundColor: ['#5fd068', '#4a4a70'], borderWidth: 0 }] },
        options: { maintainAspectRatio: false, rotation: -90, circumference: 180, cutout: '75%' }
    })
}

const visitsEl = document.getElementById('visitsChart')
if (visitsEl) {
    const hours = JSON.parse(visitsEl.dataset.hours)
    new Chart(visitsEl, {
        type: 'line',
        data: {
            labels: hours.map(row => row.h + ':00'),
            datasets: [
                { label: 'Views', data: hours.map(row => row.views), borderColor: '#38bdf8' },
                { label: 'Visitors', data: hours.map(row => row.visitors), borderColor: '#facc15' }
            ]
        },
        options: { maintainAspectRatio: false }
    })
}