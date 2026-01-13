// Site Configuration
const siteConfig = {
    name: "Baztit Robotics",
    tagline: "Agile Industrial Robotics Engineered for Production",
    description: "Streamline manufacturing with autonomous precision and scalable automation solutions designed for the factory of the future.",
    
    // Contact Information
    contact: {
        email: "info@baztit.com",
        phone: "+971-XXX-XXXX",
        location: "Dubai, UAE"
    },
    
    // Social Media
    social: {
        linkedin: "#",
        youtube: "#",
        instagram: "#",
        twitter: "#"
    },
    
    // Statistics
    stats: {
        yearsExperience: "10+",
        unitsDeployed: "500+",
        uptimeGuaranteed: "99.9%",
        globalSupport: "24/7"
    },
    
    // Colors (matching Tailwind config)
    colors: {
        primary: "#0a2461",
        accent: "#FF6B35",
        secondaryAccent: "#3BCEAC",
        backgroundLight: "#f6f6f8",
        backgroundDark: "#0B1019",
        cardDark: "#151b26"
    },
    
    // Navigation
    navigation: {
        main: [
            { label: "Solutions", url: "/pages/solutions/", hasDropdown: true },
            { label: "Industries", url: "/pages/industries/", hasDropdown: true },
            { label: "Technology", url: "/pages/technology.html" },
            { label: "Case Studies", url: "/pages/case-studies/" },
            { label: "Resources", url: "/pages/resources.html", hasDropdown: true },
            { label: "About", url: "/pages/about.html" },
            { label: "Contact", url: "/pages/contact.html" }
        ]
    }
};

// Export for use in other files
if (typeof module !== 'undefined' && module.exports) {
    module.exports = siteConfig;
}

