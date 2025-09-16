const toggles = document.querySelector(".baloon-info");
const inputs = document.querySelectorAll("input[type='checkbox'][name='faq']");

toggles.addEventListener("click", () => {
    toggles.classList.toggle("active");
});

inputs.forEach((input) => {
    input.addEventListener("click", () => {
        const faqInfo = input.parentElement.querySelector(".faq-info");

        if (input.checked && faqInfo) {
            faqInfo.scrollIntoView({
                behavior: "smooth",
                block: "end",
            });
        } else {
            window.scrollTo({
                top: 0,
                behavior: "smooth",
            });
        }
    });
});
