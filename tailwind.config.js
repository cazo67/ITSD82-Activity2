export default {
  content: [
    "./resources/**/*.blade.php",
    "./resources/**/*.js",
    "./resources/**/*.vue",
  ],
  theme: {
    extend: {
      backgroundImage: {
        // EXACT stops you gave:
        // 0% #203C2E, 50% #336449, 100% #336449
        "auth-brand": "linear-gradient(135deg, #203C2E 0%, #336449 50%, #336449 100%)",
      },
      boxShadow: {
        soft: "0 10px 30px rgba(0,0,0,0.08)",
      },
    },
  },
  plugins: [],
};
