document.getElementById("enquiryForm").addEventListener("submit", async function (e) {

    e.preventDefault();

    const formData = new FormData(this);

    const data = {
        first_name: formData.get("name"),
        email: formData.get("email"),
        mobile: formData.get("number"),
        center: formData.get("cn"),
        course: formData.get("cr")
    };

    console.log(data);

    try {

        const response = await fetch(url, {
            method: "POST",

            headers: {
                "Content-Type": "application/json"
            },

            body: JSON.stringify(data)
        });

        const result = await response.json();

        console.log(result);

        document.getElementById("responseMsg").innerHTML =
            result.message;

    }
    catch (error) {

        console.log(error);

        document.getElementById("responseMsg").innerHTML =
            "Error occurred";

    }
    console.log(response);

});