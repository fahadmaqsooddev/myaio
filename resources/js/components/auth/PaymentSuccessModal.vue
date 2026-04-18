<template>
  <div
    v-if="visible"
    class="fixed inset-0 z-50 flex items-center justify-center bg-black/60 backdrop-blur-sm"
  >
    <div
      class="bg-white w-[420px] rounded-2xl shadow-2xl relative overflow-hidden"
    >
      <!-- Top border glow -->
      <div
        class="absolute inset-x-0 top-0 h-[3px] bg-gradient-to-r from-blue-500 to-purple-500"
      ></div>

      <!-- Close -->
      <button
        @click="close"
        class="absolute top-4 right-4 text-gray-400 hover:text-gray-700 transition"
      >
        <svg
          xmlns="http://www.w3.org/2000/svg"
          class="w-5 h-5"
          fill="none"
          stroke="currentColor"
          viewBox="0 0 24 24"
        >
          <path
            stroke-linecap="round"
            stroke-linejoin="round"
            stroke-width="2"
            d="M6 18L18 6M6 6l12 12"
          />
        </svg>
      </button>

      <!-- Header -->
      <div class="flex flex-col items-center pt-10 pb-6">
        <div
          class="w-16 h-16 rounded-full flex items-center justify-center bg-gradient-to-br from-purple-500 to-blue-500 shadow-md"
        >
          <svg
            xmlns="http://www.w3.org/2000/svg"
            class="w-8 h-8 text-white"
            fill="none"
            stroke="currentColor"
            stroke-width="2.5"
            viewBox="0 0 24 24"
          >
            <path
              stroke-linecap="round"
              stroke-linejoin="round"
              d="M5 13l4 4L19 7"
            />
          </svg>
        </div>
        <h2 class="text-xl font-semibold text-gray-900 mt-4">
          Payment Success!
        </h2>
      </div>

      <div class="border-t border-dashed border-gray-300 mx-6 mb-4"></div>

      <!-- Payment Details -->
      <div class="px-6 pb-2 text-gray-700 text-sm space-y-3">
        <div class="flex justify-between">
          <span>Reference Number</span>
          <span class="font-medium">{{ details.reference }}</span>
        </div>
        <div class="flex justify-between">
          <span>Date</span>
          <span>{{ details.date }}</span>
        </div>
        <div class="flex justify-between">
          <span>Time</span>
          <span>{{ details.time }}</span>
        </div>
        <div class="flex justify-between">
          <span>Payment Method</span>
          <span class="font-medium">{{ details.method }}</span>
        </div>
      </div>

      <!-- Total -->
      <div
        class="mx-6 mt-4 mb-6 bg-gray-100 rounded-lg px-4 py-3 flex justify-between items-center"
      >
        <span class="text-gray-600 text-sm">Amount Paid</span>
        <span class="text-gray-900 text-xl font-semibold"
          >${{ details.amount.toFixed(2) }}</span
        >
      </div>

      <!-- Footer Buttons -->
      <div
        class="flex items-center justify-between border-t border-gray-200 px-6 py-4"
      >
        <button
          @click="downloadPDF"
          class="text-blue-600 text-sm font-medium hover:underline flex items-center gap-2"
        >
          <svg
            xmlns="http://www.w3.org/2000/svg"
            class="w-4 h-4"
            fill="none"
            stroke="currentColor"
            stroke-width="2"
            viewBox="0 0 24 24"
          >
            <path
              stroke-linecap="round"
              stroke-linejoin="round"
              d="M12 4v16m8-8H4"
            />
          </svg>
          Download PDF
        </button>
        <button
          @click="complete"
          class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-2 rounded-lg text-sm font-medium transition"
        >
          Close & Continue
        </button>
      </div>
    </div>
  </div>
</template>

<script setup>
import { jsPDF } from "jspdf";

const props = defineProps({
  visible: Boolean,
  details: {
    type: Object,
    default: () => ({
      reference: "00056273",
      date: "Oct 10, 2025",
      time: "07:30 PM",
      method: "Credit Card",
      amount: 2800,
      plan_name: "Steady & Solid",
      customer_name: "David Miller",
      business_name: "Pixel",
      address: "New York Ave, Quezon City, Met",
      country: "Philippines",
      currency: "USD",
    }),
  },
});

const emit = defineEmits(["close", "download", "complete"]);

function close() {
  emit("close");
}
function complete() {
  emit("complete");
}

function downloadPDF() {
  const pdf = new jsPDF("p", "mm", "a4");
  const pageWidth = pdf.internal.pageSize.getWidth();

  // Gradient-like header
  pdf.setFillColor(45, 60, 130); // dark blue
  pdf.rect(0, 0, pageWidth, 40, "F");

  pdf.setTextColor(255, 255, 255);
  pdf.setFont("helvetica", "bold");
  pdf.setFontSize(22);
  pdf.text("Payment Receipt", pageWidth / 2, 25, { align: "center" });

  // Success badge
  pdf.setDrawColor(100, 180, 255);
  pdf.setLineWidth(1.5);
  pdf.circle(pageWidth / 2, 55, 10);
  pdf.setFontSize(18);
  pdf.text("✓", pageWidth / 2 - 3, 61);

  // Payment success text
  pdf.setFontSize(16);
  pdf.setTextColor(0, 128, 0);
  pdf.text("Payment Successful", pageWidth / 2, 80, { align: "center" });

  // Card container background
  pdf.setFillColor(245, 245, 245);
  pdf.roundedRect(15, 95, pageWidth - 30, 110, 6, 6, "F");

  // Transaction details
  pdf.setTextColor(50);
  pdf.setFont("helvetica", "bold");
  pdf.setFontSize(13);
  pdf.text("Transaction Details", 25, 110);

  pdf.setFont("helvetica", "normal");
  pdf.setFontSize(12);
  let y = 120;

  const details = [
    ["Reference Number", props.details.reference],
    ["Date", props.details.date],
    ["Time", props.details.time],
    ["Payment Method", props.details.method],
    [
      "Amount Paid",
      `$${props.details.amount.toFixed(2)} ${props.details.currency || "USD"}`,
    ],
    ["Plan Name", props.details.plan_name],
  ];

  details.forEach(([label, value]) => {
    pdf.setTextColor(80);
    pdf.text(label, 30, y);
    pdf.setTextColor(30);
    pdf.text(String(value), 100, y);
    y += 10;
  });

  // Divider
  pdf.setDrawColor(200);
  pdf.line(25, y + 2, pageWidth - 25, y + 2);
  y += 14;

  // Customer details
  pdf.setFont("helvetica", "bold");
  pdf.setTextColor(50);
  pdf.text("Customer Information", 25, y);
  y += 10;
  pdf.setFont("helvetica", "normal");
  pdf.setTextColor(30);

  const customerInfo = [
    ["Customer Name", props.details.customer_name],
    ["Business Name", props.details.business_name],
    ["Address", props.details.address],
    ["Country", props.details.country],
  ];

  customerInfo.forEach(([label, value]) => {
    pdf.setTextColor(80);
    pdf.text(label, 30, y);
    pdf.setTextColor(30);
    pdf.text(String(value), 100, y);
    y += 10;
  });

  // Footer Thank You section
  pdf.setFillColor(245, 248, 255);
  pdf.rect(0, 250, pageWidth, 40, "F");

  pdf.setTextColor(70, 70, 70);
  pdf.setFontSize(11);
  pdf.text("Thank you for choosing Pixel!", pageWidth / 2, 265, {
    align: "center",
  });
  pdf.text("© 2025 Pixel Inc. | All rights reserved", pageWidth / 2, 275, {
    align: "center",
  });

  // Save the file
  pdf.save(`Payment_Receipt_${props.details.reference}.pdf`);

  emit("download");
}

</script>
