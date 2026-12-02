
const endpoint = new URL("../../api/tables.php", import.meta.url)

export async function fecthDataBase(){

    try {
        const response = await fetch(endpoint)
        const data = await response.json()

        if(!response.ok){throw new Error(JSON.stringify(data))}

        console.log(data)
        return data

    } catch (error) {
        console.log(error)
    }
   
}

export async function postTableToServer(data){

    try {
    const response = await fetch(endpoint,{
            method: "POST",
            headers:{
                "Content-Type": "application/json"
            },
            body: JSON.stringify(data)
        })
        const result = await response.json()

        if (response.status == 500) {
            throw new Error(JSON.stringify(result))
        } 

        return result.message
    } catch (error) {
        console.log(error)
        return "Erro ao salvar os dados!"
    }

}


export async function deleteTableOfServerById(id){

    try {
        const url = new URL(endpoint)
        url.searchParams.set("id", id)
        const response = await fetch(url, {method:"delete"})
        
        const result =  await response.json()
         
        if (response.status == 500) {
            throw new Error(JSON.stringify(result))
        } 

        return result.message

    } catch (error) {
        console.log(error)
        return "Erro ao deletar a tabela!"
    }

    
   
}

export async function updateTableOnServer(table){
     try {
    const response = await fetch(endpoint,{
            method: "PUT",
            headers:{
                "Content-Type": "application/json"
            },
            body: JSON.stringify(table)
        })
        const result = await response.json()

        if (response.status == 500) {
            throw new Error(JSON.stringify(result))
        } 

        console.log(result)
        return result.message 

    } catch (error) {
        console.log(error)
        console.log(table)
        return "Erro ao atualizar os dados!"
    }
}


 