
const btnAddItem = Array.from(document.querySelectorAll(".btn-add-item"))
const btnAddSection = document.querySelector("#btn-add-section")
const body = document.querySelector('body')





let productSectionTemplate =
 `
            <div class="table">
                <div class="tbl-title tbl-rows">
                    <input 
                        class="tbl-name"  
                        tabindex="0"
                        placeholder="Nome da seção?"
                    >
                    <button class="btn-save-data">salvar</bottom>
                </div>
                <div class="wrapper-header-body">
                   <div class="tbl-header">
                        <div class="tbl-rows">
                            <div class="celulas column-name">Nome</div>
                            <div class="celulas column-price">Preço</div>
                            <div class="celulas column-description">Observação (Opcional)</div>
                        </div>
                    </div>
                    <div class="tbl-body">
                    
                    </div>
                </div>
                    
                <div class="tbl-footer tbl-rows">
                    <button data-btn-name="btn-add-item" class="btn-add-item">➕ Adicionar novo Item</button>
                </div>
            </div>
            
 `

function sendDataToServer(data){

}

function throwMessage(message, typeMessage, spawn){
    const modalMessage = document.createElement('dialog')
  
    modalMessage.className = 'ms-wrapper'
    modalMessage.innerHTML = `
            <div class="ms-conteiner">
                <h3 class="ms-title">
                    ${(typeMessage == 'ERROR')? 'Erro!   <small>❌</small>': (typeMessage == 'WARNIG')? 'Aviso!   <small>⚠️</small>': ''}
                </h3>
                <p class="ms-p">${message}</p>
            </div>
    `
    body.appendChild(modalMessage)
    modalMessage.showModal()

    setTimeout(()=>{
        modalMessage.close()
    },3000)

}







function formatDataFromTable (table){
    const items = Array.from(table.querySelectorAll(".tbl-body .tbl-rows"))
    const nameTable = table.querySelector(".tbl-title .tbl-name").value

    try {
        if (!nameTable){throw new Error("O campo \"Nome da seção\" é obrigatorio!")}

        const tableJSON = {
            id: null,
            name: nameTable,
            body: []
        }

        items.forEach((item)=>{
            const nameItem = item.querySelector(".column-name").textContent 
            const priceItem = item.querySelector(".column-price").textContent 
            const descriptionItem = item.querySelector(".column-description").textContent || null

            if (!nameItem){throw new Error("O campo \"Nome\" é obrigatorio!")}
            if (!priceItem){throw new Error("O campo \"Preço\" é obrigatorio!")}

            tableJSON.body.push(
                {id:tableJSON.body.length, name: nameItem, price: priceItem, description: descriptionItem}
            )
        })

        console.log(tableJSON)
        return tableJSON

    } catch (error) {
        throwMessage(error.message, 'ERROR', table)
    }
    

    
   

}

function newSection (){
    let wrapper = document.createElement("div")

    wrapper.innerHTML =  productSectionTemplate
    
    wrapper.querySelector(".btn-add-item").addEventListener("click",(e)=>{
        const table = e.target.closest(".table")
        table.querySelector(".tbl-body")
        .innerHTML += ` 
            <div class="tbl-rows">
                <div tabindex="0" contenteditable="true" class="celulas column-name"></div>
                <div tabindex="0" contenteditable="true"  class="celulas column-price"></div>
                <div tabindex="0" contenteditable="true" class="celulas column-description"></div>
            </div>`
    })
    
    document.querySelector(".main")
        .insertBefore(wrapper, btnAddSection)


    console.log("Nova seção criada!")

    wrapper.querySelector(".btn-save-data").addEventListener("click",(e)=>{
        formatDataFromTable(e.target.closest(".table"))
        
    })


}




    





btnAddSection.addEventListener("click", ()=>{
    newSection()
})


