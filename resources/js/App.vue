<template>
    <!-- Основной блок -->
    <div class="block-app">
        <div class="alerts-block">
            <!-- Место для alert -->
        </div>

        <!-- Блок с логотипом -->
        <div class="logo-block">
            <div class="logo">
                <img src="@/img/logo.svg" alt="" />
            </div>
            <h2>Курсы веб-разработки</h2>
        </div>

        <!-- Форма заявки -->
        <form action="" method="post" novalidate @submit.prevent="btnSubmit()">
            <div class="mb-3">
                <div class="field">
                    <input
                        :disabled="isLoading"
                        type="text"
                        class="input required"
                        :class="{ 'input-error': errors.name }"
                        placeholder=" "
                        id="name"
                        v-model="name"
                    />
                    <label for="name">Имя</label>
                </div>
                <p class="error-text" v-if="errors.name">{{ errors.name }}</p>
            </div>
            <div class="mb-3">
                <div class="field">
                    <input
                        :disabled="isLoading"
                        type="tel"
                        class="input required"
                        :class="{ 'input-error': errors.phone }"
                        placeholder=" "
                        id="phone"
                        v-model="phone"
                    />
                    <label for="phone">Телефон</label>
                </div>
                <p class="error-text" v-if="errors.phone">{{ errors.phone }}</p>
            </div>
            <div class="mb-3">
                <div class="field">
                    <input
                        :disabled="isLoading"
                        type="email"
                        class="input required"
                        :class="{ 'input-error': errors.email }"
                        placeholder=" "
                        id="email"
                        v-model="email"
                    />
                    <label for="email">Email</label>
                </div>
                <p class="error-text" v-if="errors.email">{{ errors.email }}</p>
            </div>
            <div class="mb-3">
                <div class="field">
                    <input
                        :disabled="isLoading"
                        type="text"
                        class="input"
                        placeholder=" "
                        id="success"
                        v-model="success"
                    />
                    <label for="success">Код</label>
                </div>
            </div>
            <button class="btn" type="submit" :disabled="isLoading">
                Оставить заявку
            </button>
        </form>
    </div>
</template>
<script>
export default {
    name: "App",
    data() {
        return {
            serverURL: "http://127.0.0.1:8000/api/",
            isLoading: false,
            name: "",
            phone: "",
            email: "",
            success: "",
            errors: {},
            successAlert: {
                true: "alert-success",
                false: "alert-error",
            },
        };
    },

    methods: {
        // Обработка нажатия кнопки "Оставить заявку".
        btnSubmit() {
            // Проверка заполненности
            this.errors = {};
            let hasErrors = false;

            if (this.name == "") {
                this.errors.name = "Поле Имя обязательно";
                hasErrors = this;
            }

            if (this.phone.length < 10) {
                this.errors.phone = "Tелефон минимум 10 цифр";
                hasErrors = this;
            }

            if (this.phone == "") {
                this.errors.phone = "Поле Телефон обязательно";
                hasErrors = this;
            }

            if (!this.email.includes("@")) {
                this.errors.email = "Введите корректный E-mail";
                hasErrors = this;
            }

            if (this.email == "") {
                this.errors.email = "Поле E-mail обязательно";
                hasErrors = this;
            }

            if (hasErrors) {
                this.alertCastom(
                    "alert-error",
                    "Ошибка: проверьте заполнение полей",
                );
            } else {
                this.isLoading = true;
                let formdata = new FormData();
                formdata.append("name", this.name);
                formdata.append("phone", this.phone);
                formdata.append("email", this.email);
                formdata.append("success", this.success);
                this.server("submit", "POST", formdata)
                    .then((result) => {
                        if (result.errors) {
                            this.errors = result.errors;
                        } else {
                            this.alertCastom(
                                this.successAlert[result.success],
                                result.message,
                            );
                        }
                        this.isLoading = false;
                    })
                    .catch((error) => console.error(error));
            }
        },

        // Alert-уведомления
        alertCastom(type, text) {
            let alertsBlock = document.querySelector(".alerts-block");
            let alertCastom = document.createElement("div");
            alertCastom.classList.add("alert-castom");
            alertCastom.classList.add(type);
            alertCastom.innerHTML = `
                <i class="bi bi-check-circle i-success"></i>
                <i class="bi bi-x-circle i-error"></i> ${text}
                <div class="line-bar"></div>
            `;
            alertsBlock.append(alertCastom);
            setTimeout(() => {
                alertCastom.classList.add("alert-close");
                setInterval(() => {
                    alertCastom.remove();
                }, 500);
            }, 5000);
        },

        // Функция отправки на сервер
        async server(route, method, formdata) {
            let myHeaders = new Headers();
            myHeaders.append("Accept", "accept/json");

            let requestOptions = {
                method: method,
                headers: myHeaders,
                redirect: "follow",
            };

            if (method != "GET") {
                requestOptions.body = formdata;
            }

            return await fetch(this.serverURL + route, requestOptions).then(
                (response) => {
                    return response.json();
                },
            );
        },
    },
};
</script>
