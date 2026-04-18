<template>
    <div
      class="checkout-page flex flex-col lg:flex-row gap-8 px-6 py-10 justify-center bg-[#0f1014] text-gray-200 min-h-[calc(100vh-4rem)]"
    >
      <!-- Payment Form -->
      <div
        class="w-full max-w-2xl bg-gradient-to-br from-[#15161a] to-[#1a1b20] rounded-2xl border border-[#24262b] shadow-xl p-8 relative overflow-hidden"
      >
        <div
          class="absolute bottom-0 left-0 w-[300px] h-[300px] bg-gradient-to-tr from-purple-700/30 to-blue-600/20 blur-3xl rounded-full"
        ></div>
  
        <h2
          class="text-2xl font-semibold mb-6 bg-gradient-to-r from-purple-400 to-blue-500 bg-clip-text text-transparent relative z-10"
        >
          Payment Details
        </h2>
  
        <form ref="paymentForm" @submit.prevent class="space-y-5 relative z-10">
          <!-- Amount -->
          <div>
            <label class="block text-sm mb-2 text-gray-400">Amount</label>
            <input
              v-model="form.amount"
              type="number"
              class="aio-input"
              placeholder="10.00"
            />
          </div>
  
          <div class="grid grid-cols-2 gap-4">
            <div>
              <label class="block text-sm mb-2 text-gray-400">First Name</label>
              <input v-model="form.firstname" type="text" class="aio-input" />
            </div>
  
            <div>
              <label class="block text-sm mb-2 text-gray-400">Last Name</label>
              <input v-model="form.lastname" type="text" class="aio-input" />
            </div>
          </div>
  
          <div>
            <label class="block text-sm mb-2 text-gray-400">Email</label>
            <input v-model="form.email" type="email" class="aio-input" />
          </div>
  
          <div>
            <label class="block text-sm mb-2 text-gray-400">Postal Code</label>
            <input v-model="form.zip" type="text" class="aio-input" />
          </div>
  
          <!-- Collect.js Fields -->
          <div>
            <label class="block text-sm mb-2 text-gray-400">Card Number</label>
            <div id="demoCcnumber" class="aio-input"></div>
          </div>
  
          <div class="grid grid-cols-2 gap-4">
            <div>
              <label class="block text-sm mb-2 text-gray-400">Expiry</label>
              <div id="demoCcexp" class="aio-input"></div>
            </div>
            <div>
              <label class="block text-sm mb-2 text-gray-400">CVV</label>
              <div id="demoCvv" class="aio-input"></div>
            </div>
          </div>
  
          <button
            id="demoPayButton"
            type="button"
            class="w-full py-3 mt-6 bg-gradient-to-r from-purple-600 to-blue-600 hover:from-purple-500 hover:to-blue-500 rounded-xl text-white font-medium shadow-lg shadow-blue-800/30 transition"
          >
            Pay Now
          </button>
        </form>
      </div>
    </div>
  </template>
  
  <script setup>
  import { ref, onMounted } from "vue";
  import Swal from "sweetalert2";
  
  const form = ref({
    amount: "10.00",
    firstname: "",
    lastname: "",
    email: "",
    zip: "",
  });
  
  const paymentForm = ref(null);
  const TOKENIZATION_KEY = import.meta.env.VITE_NMI_TOKENIZATION_KEY;
  
  onMounted(() => {
    const script = document.createElement("script");
    script.src = "https://secure.nmi.com/token/Collect.js";
    script.async = true;
    script.setAttribute("data-tokenization-key", TOKENIZATION_KEY);
  
    script.onload = () => {
      console.log("✅ Collect.js loaded");
  
      window.CollectJS.configure({
        paymentSelector: "#demoPayButton",
        variant: "inline",
        fields: {
          ccnumber: {
            selector: "#demoCcnumber",
            placeholder: "0000 0000 0000 0000",
          },
          ccexp: {
            selector: "#demoCcexp",
            placeholder: "MM / YY",
          },
          cvv: {
            display: "show",
            selector: "#demoCvv",
            placeholder: "123",
          },
        },
        price: form.value.amount,
        currency: "USD",
        country: "US",
  
        invalidCss: {
          color: "#ff4d4f",
          border: "1px solid #ff4d4f",
        },
        validCss: {
          color: "#e5e7eb",
          border: "1px solid #2ecc71",
        },
        placeholderCss: {
          color: "rgba(255,255,255,0.3)",
          "font-weight": "400",
        },
        focusCss: {
          color: "#fff",
          border: "1px solid #7e5bef",
        },
  
        validationCallback: (field, status, message) => {
          if (!status) {
            Swal.fire({
              icon: "error",
              title: "Invalid Field",
              text: `${field.toUpperCase()} - ${message}`,
              toast: true,
              position: "top-end",
              timer: 3000,
              showConfirmButton: false,
              background: "#1a1b20",
              color: "#fff",
            });
          }
        },
  
        fieldsAvailableCallback: () => {
          console.log("✅ Collect.js fields rendered");
        },
  
        callback: (response) => {
          if (response.token) {
            console.log("✅ Payment Token:", response.token);
            Swal.fire({
              icon: "success",
              title: "Payment Token Created",
              text: response.token,
              toast: true,
              position: "top-end",
              timer: 4000,
              showConfirmButton: false,
              background: "#15161a",
              color: "#e5e7eb",
            });
  
            // add token to hidden field
            const input = document.createElement("input");
            input.type = "hidden";
            input.name = "payment_token";
            input.value = response.token;
            paymentForm.value.appendChild(input);
          } else {
            Swal.fire({
              icon: "error",
              title: "Tokenization Failed",
              text: response.error.message,
              toast: true,
              position: "top-end",
              timer: 4000,
              showConfirmButton: false,
              background: "#1a1b20",
              color: "#fff",
            });
          }
        },
      });
    };
  
    document.body.appendChild(script);
  });
  </script>
  
  <style scoped>
  .aio-input {
    width: 100%;
    background-color: #1c1d22;
    border: 1px solid #2b2d33;
    color: #e5e7eb;
    padding: 0.75rem;
    border-radius: 0.75rem;
    outline: none;
    font-size: 0.95rem;
    transition: border-color 0.2s, box-shadow 0.2s;
  }
  
  .aio-input:focus {
    border-color: #7e5bef;
    box-shadow: 0 0 0 3px rgba(126, 91, 239, 0.2);
  }
  </style>
  