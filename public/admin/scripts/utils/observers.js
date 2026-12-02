const STATUS = Object.freeze({
    NOT_SAVE: -1,
    OUTDATED: 0,
    SAVED: 1
})

export function observerTable(table) {
    const observer = new MutationObserver((mutations, observe)=>{
        const status = table.getAttribute("data-status")
        
        if (!(status == STATUS.NOT_SAVE)){
            table.setAttribute("data-status", STATUS.OUTDATED)
            table.id = "is-not-saved"
        }


    
        
    
        console.log("O Observador viu isso!!!")
        
    })

    observer.observe(table, {
        childList: true,
        characterData: true,
        subtree: true
    })
}  