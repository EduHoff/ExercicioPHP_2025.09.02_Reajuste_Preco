const reajuste_slider = document.querySelector("#reajuste_slider")
const percentual_display = document.querySelector("#percentual_display")
const bntCalcular = document.querySelector("#bntCalcular")

reajuste_slider.addEventListener('change', ()=>{
    percentual_display.textContent = reajuste_slider.value + "%"
})