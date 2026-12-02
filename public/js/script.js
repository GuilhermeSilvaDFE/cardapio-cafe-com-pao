let anchors = document.querySelectorAll(".search__item")
let products = document.querySelectorAll(".title-product")
let search = document.querySelector(".search")

products.forEach((product)=>{
    let anchorHrefValue = product.id
    let anchorName = "▫️ " + product.textContent.toLocaleLowerCase() 


    search.innerHTML += `<a href="#${anchorHrefValue}" class="search__item">${anchorName}</a>`
})
