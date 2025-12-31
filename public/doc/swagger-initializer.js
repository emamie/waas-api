window.onload = function() {
  window.ui = SwaggerUIBundle({
      url: window.location.href.replace(/\/doc.*$/, "/openapi"),
      dom_id: '#swagger-ui',
      deepLinking: true,
      docExpansion: "none", // <-- collapse all sections by default
      presets: [
          SwaggerUIBundle.presets.apis,
          SwaggerUIStandalonePreset
      ],
      plugins: [
          SwaggerUIBundle.plugins.DownloadUrl
      ],
      layout: "StandaloneLayout",
      persistAuthorization: true,
      filter: true           // فیلد جستجو فعال باشه
  });
};
