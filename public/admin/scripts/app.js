import {fecthDataBase, postTableToServer, deleteTableOfServerById, updateTableOnServer} from "./api/fetch.js"
import {observerTable} from "./utils/observers.js"

const btnAddItem    = Array.from(document.querySelectorAll(".btn-add-item"))
const btnAddSection = document.querySelector("#btn-add-section")
const body          = document.querySelector('body')
const main          = document.querySelector('.main')
const database      = await fecthDataBase() 
const STATUS = Object.freeze({
    NOT_SAVE: -1,
    OUTDATED: 0,
    SAVED: 1
})



function deleteElementOnDOM (element){
    element.id = "was-deleted"

    console.log(element)
    setTimeout(()=>{
        element.remove()
    }, 1000)
}

function currencyMask(wrapper){
     Array
        .from(wrapper.querySelectorAll(".tbl-body .column-price"))
        .forEach((column)=>{
            column.addEventListener("input", (e)=>{
                let column = e.target
                let values = column.textContent.replace(/\D/g,"")
                let centavos = Number(values) 
                let real = centavos / 100
  
                
                column.textContent = real.toFixed(2)
                
                const range = document.createRange()
                range.selectNodeContents(column)
                range.collapse(false)

                const selection = window.getSelection()
                selection.removeAllRanges()
                selection.addRange(range)


            })
    
        })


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
    let nameTable = table.querySelector(".tbl-title .tbl-name").value
    const id = table.getAttribute("data-id")


    

    try {
        if (!nameTable){throw new Error("O campo \"Nome da seção\" é obrigatorio!")}
        if (!items.length){throw new Error("A tabela estar vazia. Adicione pelo menos um produto.")}

        const tableJSON = {
            table_name: nameTable,
            id: id,
            body: []
        }

        items.forEach((item)=>{
            let nameItem = item.querySelector(".column-name").textContent 
            let priceItem = item.querySelector(".column-price").textContent
            let descriptionItem = item.querySelector(".column-description").textContent || null

            priceItem = (priceItem != "0.00")? priceItem: false

            if (!nameItem){throw new Error("O campo \"Nome\" da coluna é obrigatorio!")}
            if (!priceItem){throw new Error("O campo \"Preço\" é obrigatorio!")}

            tableJSON.body.push(
                {id:tableJSON.body.length, nome_pedido: nameItem, preco: priceItem, observacao: descriptionItem}
            )
        })

        return tableJSON

    } catch (error) {
        throwMessage(error.message, 'ERROR', table)
    }
    

    
   

}

function btnDeleteRow (row){
    const table = row.closest(".table")
    const statusTable = table.getAttribute("data-status")
    
    row.querySelector(".btn-delete-row").addEventListener("click", (e)=>{
        if(statusTable == STATUS.SAVED){
            table.setAttribute("data-status", STATUS.OUTDATED)
        }
        deleteElementOnDOM(row)

        throwMessage(`Produto <span id="is-color-red"> ${row.querySelector(".column-name").textContent} </span> excluído com sucesso!` )
    })
} 

function addItemIntoTable (tableBody, name, price, description){
        
    tableBody.innerHTML += ` 
        <div class="tbl-rows">
            <div tabindex="0" class="celulas column-name" contenteditable="true" >${name || ''}</div>
            <div tabindex="0" contenteditable="true"  class="celulas column-price">${price || '0.00'}</div>
            <div tabindex="0" contenteditable="true" class="celulas column-description">${description || ''}</div>
            <button class="btn-delete-row"><img class="icon-trash" src="./assets/icon-trash.png" ></button>
        </div>`

    currencyMask(tableBody.closest(".wrapper-table"))

    tableBody.querySelectorAll(".tbl-rows").forEach((rows)=>{
        btnDeleteRow(rows)
    })
   
}

function newSection (table){
    const wrapper = document.createElement("div")
    const id = document.querySelectorAll(".table").length
    const productSectionTemplate =
    `
                <div  class="table" tabindex="0" data-status="${STATUS.NOT_SAVE}" data-id="${id}">
                    <div class="tbl-title tbl-rows">
                        <input 
                            class="tbl-name"  
                            tabindex="0"
                            placeholder="Nome da seção?"
                        >
                        
                        <div class="tbl-conteiner-actions">
                            <button class="btn-save-data btn-default">Salvar</button>
                            <button class="btn-delete-data btn-default">Deletar</button>
                        </div>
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

    wrapper.innerHTML   =  productSectionTemplate
    wrapper.className   = "wrapper-table"
    const tableTemplate = wrapper.querySelector(".table")

    tableTemplate.addEventListener("focusin", (e)=>{
        const elementInFocus = e.target

        if(elementInFocus.classList.contains("icon-trash") || elementInFocus.classList.contains("btn-delete-row")){
            return 0
        }

        elementInFocus.scrollIntoView({
            behavior: "smooth",
            block: "center"

        })
      
        
    })

    
    

    if (table){
        wrapper.querySelector(".tbl-name").value = table.table_name 
        wrapper.querySelector("[data-status]").setAttribute("data-status", STATUS.SAVED)
       
        table.body.forEach((row)=>{
            addItemIntoTable(wrapper.querySelector(".tbl-body"), row["nome_pedido"], row["preco"], row["observacao"])
            
        })

    }
    
    wrapper.querySelector(".btn-save-data").addEventListener("click",async(e)=>{
        const table = e.target.closest(".table")
        const data = formatDataFromTable(table)
        
        if(!data){return 0}
        
        const status = tableTemplate.getAttribute("data-status")

        if(status == STATUS.NOT_SAVE){

            const response = await postTableToServer(data)
            tableTemplate.setAttribute("data-status", STATUS.SAVED)
            throwMessage(response, "WARNIG")

            table.id = ""
        

        }else if(status == STATUS.OUTDATED){

            const response = await updateTableOnServer(data)
            tableTemplate.setAttribute("data-status", STATUS.SAVED)
            throwMessage(response, "WARNIG")

            table.id = ""
            
        }else {
            throwMessage("Essa tabela já foi salva!", "WARNIG")
        }


        if(status == STATUS.SAVED){
            table.id = ""
        }
       
       
        
    })

  

    wrapper.querySelector(".btn-delete-data").addEventListener("click",async(e)=>{
        const table = e.target.closest(".table")
        const id = table.getAttribute("data-id")
        const wrapperTable = e.target.closest(".wrapper-table")
       

        if (table.getAttribute("data-status") == STATUS.NOT_SAVE){
            deleteElementOnDOM(wrapperTable)

            throwMessage("Tabele deletada", 'WARNIG')
    
        }else{
            deleteElementOnDOM(wrapperTable)

            const response = await deleteTableOfServerById(id)
            throwMessage(response, 'WARNIG')
            console.log(response)
        }


       

        
    })

    wrapper.querySelector(".btn-add-item").addEventListener("click",(e)=>{
        const tableBody = e.target.closest(".table").querySelector(".tbl-body")
        addItemIntoTable(tableBody)
    })

    wrapper.querySelector(".tbl-name").addEventListener("input", (e)=>{
        const status = tableTemplate.getAttribute("data-status")


        if (!(status == STATUS.NOT_SAVE)){
            tableTemplate.setAttribute("data-status", STATUS.OUTDATED)
            tableTemplate.id = "is-not-saved"
        }




    })





    observerTable(tableTemplate)

    main.insertBefore(wrapper, btnAddSection)
    console.log("Nova seção criada!")

    return wrapper

}



for (let i = 0; i < database.length; i++){
    newSection(database[i])
}


btnAddSection.addEventListener("click", ()=>{
    const newTable = newSection()

    newTable.scrollIntoView({
        behavior: "smooth",
        block: "center"

    })
})


