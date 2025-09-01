import React, { useState, useEffect } from 'react';
import { motion, useScroll, useTransform } from 'framer-motion';
import { ShoppingCart, Package, Truck, Globe, Zap, TrendingUp, DollarSign, Users, Star, ArrowRight, CheckCircle, Play, Award, Shield, Clock, Phone, Mail, MapPin } from 'lucide-react';
import './App.css';

// Header Component
const Header = ({ activeSection, scrollToSection }) => {
  const [isMenuOpen, setIsMenuOpen] = useState(false);

  return (
    <header className="header">
      <div className="container">
        <div className="header-content">
          <div className="logo">
            <div className="logo-icon">🚀</div>
            <div className="logo-text">
              <span className="logo-main">Vision Play Media</span>
              <span className="logo-tagline">Ecommerce Success Engine</span>
            </div>
          </div>
          
          <nav className={`nav-menu ${isMenuOpen ? 'active' : ''}`}>
            <a
              href="#home"
              className={`nav-link ${activeSection === 'home' ? 'active' : ''}`}
              onClick={() => scrollToSection('home')}
            >
              Home
            </a>
            <a
              href="#services"
              className={`nav-link ${activeSection === 'services' ? 'active' : ''}`}
              onClick={() => scrollToSection('services')}
            >
              Services
            </a>
            <a
              href="#process"
              className={`nav-link ${activeSection === 'process' ? 'active' : ''}`}
              onClick={() => scrollToSection('process')}
            >
              Process
            </a>
            <a
              href="#results"
              className={`nav-link ${activeSection === 'results' ? 'active' : ''}`}
              onClick={() => scrollToSection('results')}
            >
              Results
            </a>
            <a
              href="#contact"
              className={`nav-link ${activeSection === 'contact' ? 'active' : ''}`}
              onClick={() => scrollToSection('contact')}
            >
              Contact
            </a>
          </nav>
          
          <div className="header-cta">
            <a href="#contact" className="btn btn-primary">Start Your Store</a>
            <button 
              className="mobile-menu-toggle"
              onClick={() => setIsMenuOpen(!isMenuOpen)}
            >
              <span></span>
              <span></span>
              <span></span>
            </button>
          </div>
        </div>
      </div>
    </header>
  );
};

// Progress Bar Component
const ProgressBar = () => {
  const { scrollYProgress } = useScroll();
  const scaleX = useTransform(scrollYProgress, [0, 1], [0, 1]);
  
  return (
    <motion.div
      className="progress-bar"
      style={{ scaleX }}
    />
  );
};

// Hero Section Component
const HeroSection = () => {
  const [activePlatform, setActivePlatform] = useState('shopify');
  const [isVideoPlaying, setIsVideoPlaying] = useState(false);

  const platforms = [
    { id: 'shopify', name: 'Shopify', icon: '🛍️', color: '#96bf47' },
    { id: 'ebay', name: 'eBay', icon: '📦', color: '#86b7fe' },
    { id: 'amazon', name: 'Amazon', icon: '📚', color: '#ff9900' },
    { id: 'woocommerce', name: 'WooCommerce', icon: '🔄', color: '#7c3aed' },
    { id: 'etsy', name: 'Etsy', icon: '🎨', color: '#f56400' },
    { id: 'walmart', name: 'Walmart', icon: '🛒', color: '#007dc6' }
  ];

  const successMetrics = [
    { number: '$2.5M+', label: 'Revenue Generated', icon: DollarSign },
    { number: '500+', label: 'Stores Built', icon: Package },
    { number: '98%', label: 'Success Rate', icon: TrendingUp },
    { number: '24/7', label: 'Support', icon: Clock }
  ];

  return (
    <section id="home" className="hero-section">
      {/* Advanced Background with Ecommerce Elements */}
      <div className="hero-background">
        <div className="hero-particles">
          {[...Array(30)].map((_, i) => (
            <motion.div
              key={i}
              className="particle"
              animate={{
                y: [0, -150, 0],
                x: [0, Math.random() * 200 - 100, 0],
                opacity: [0, 1, 0],
                scale: [0, 1, 0],
                rotate: [0, 360]
              }}
              transition={{
                duration: Math.random() * 4 + 3,
                repeat: Infinity,
                delay: Math.random() * 3
              }}
            />
          ))}
        </div>
        
        {/* Floating Ecommerce Icons */}
        <div className="floating-ecommerce-icons">
          <motion.div 
            className="floating-icon shopping-cart"
            animate={{ y: [0, -20, 0], rotate: [0, 5, 0] }}
            transition={{ duration: 4, repeat: Infinity }}
          >
            🛒
          </motion.div>
          <motion.div 
            className="floating-icon package"
            animate={{ y: [0, -15, 0], rotate: [0, -5, 0] }}
            transition={{ duration: 3.5, repeat: Infinity, delay: 1 }}
          >
            📦
          </motion.div>
          <motion.div 
            className="floating-icon truck"
            animate={{ y: [0, -25, 0], x: [0, 10, 0] }}
            transition={{ duration: 5, repeat: Infinity, delay: 2 }}
          >
            🚚
          </motion.div>
          <motion.div 
            className="floating-icon globe"
            animate={{ y: [0, -18, 0], rotate: [0, 10, 0] }}
            transition={{ duration: 4.5, repeat: Infinity, delay: 0.5 }}
          >
            🌐
          </motion.div>
        </div>

        {/* Geometric Shapes */}
        <div className="hero-shapes">
          <div className="shape shape-1"></div>
          <div className="shape shape-2"></div>
          <div className="shape shape-3"></div>
          <div className="shape shape-4"></div>
        </div>
      </div>
      
      <div className="hero-content">
        {/* Trust Badge */}
        <motion.div
          className="hero-badge"
          initial={{ opacity: 0, y: 20 }}
          animate={{ opacity: 1, y: 0 }}
          transition={{ duration: 0.6 }}
        >
          <Star className="badge-icon" />
          <span>🚀 #1 Ecommerce Agency in Canada • 500+ Success Stories</span>
        </motion.div>

        {/* Main Headline */}
        <motion.h1
          className="hero-title"
          initial={{ opacity: 0, y: 50 }}
          animate={{ opacity: 1, y: 0 }}
          transition={{ duration: 0.8 }}
        >
          Build Your <span className="highlight">Ecommerce Empire</span>
          <br />
          <span className="subtitle">From Zero to $1M+ Revenue</span>
        </motion.h1>
        
        {/* Compelling Description */}
        <motion.p
          className="hero-description"
          initial={{ opacity: 0, y: 30 }}
          animate={{ opacity: 1, y: 0 }}
          transition={{ duration: 0.8, delay: 0.2 }}
        >
          We don't just build websites – we build <strong>profit-generating machines</strong>. 
          From <strong>eBay store setup</strong> to <strong>custom Shopify stores</strong>, 
          <strong>Amazon FBA optimization</strong> to <strong>Canadian shipping brokerage</strong> – 
          we handle everything so you can focus on scaling your business.
        </motion.p>

        {/* Platform Showcase */}
        <motion.div
          className="platform-showcase"
          initial={{ opacity: 0, y: 30 }}
          animate={{ opacity: 1, y: 0 }}
          transition={{ duration: 0.8, delay: 0.3 }}
        >
          <h3 className="platform-title">Choose Your Platform</h3>
          <div className="platform-grid">
            {platforms.map((platform) => (
              <motion.div
                key={platform.id}
                className={`platform-card ${activePlatform === platform.id ? 'active' : ''}`}
                onClick={() => setActivePlatform(platform.id)}
                whileHover={{ scale: 1.05 }}
                whileTap={{ scale: 0.95 }}
                style={{ '--platform-color': platform.color }}
              >
                <div className="platform-icon">{platform.icon}</div>
                <span className="platform-name">{platform.name}</span>
                <div className="platform-check">
                  <CheckCircle className="check-icon" />
                </div>
              </motion.div>
            ))}
          </div>
        </motion.div>

        {/* Success Metrics */}
        <motion.div
          className="hero-stats"
          initial={{ opacity: 0, y: 30 }}
          animate={{ opacity: 1, y: 0 }}
          transition={{ duration: 0.8, delay: 0.4 }}
        >
          {successMetrics.map((metric, index) => (
            <motion.div 
              key={index}
              className="stat-item"
              initial={{ opacity: 0, scale: 0.8 }}
              animate={{ opacity: 1, scale: 1 }}
              transition={{ duration: 0.5, delay: 0.6 + index * 0.1 }}
            >
              <div className="stat-icon">
                <metric.icon className="icon" />
              </div>
              <span className="stat-number">{metric.number}</span>
              <span className="stat-label">{metric.label}</span>
            </motion.div>
          ))}
        </motion.div>

        {/* CTA Buttons */}
        <motion.div
          className="hero-buttons"
          initial={{ opacity: 0, y: 30 }}
          animate={{ opacity: 1, y: 0 }}
          transition={{ duration: 0.8, delay: 0.6 }}
        >
          <a href="#contact" className="btn btn-primary btn-large">
            <span>🚀 Start Building Today</span>
            <ArrowRight className="btn-icon" />
          </a>
          <button 
            className="btn btn-secondary btn-large"
            onClick={() => setIsVideoPlaying(!isVideoPlaying)}
          >
            <Play className="btn-icon" />
            <span>Watch Success Story</span>
          </button>
        </motion.div>

        {/* Social Proof */}
        <motion.div
          className="social-proof"
          initial={{ opacity: 0, y: 30 }}
          animate={{ opacity: 1, y: 0 }}
          transition={{ duration: 0.8, delay: 0.8 }}
        >
          <div className="testimonial-preview">
            <div className="testimonial-avatars">
              <div className="avatar">👨‍💼</div>
              <div className="avatar">👩‍💻</div>
              <div className="avatar">👨‍🏭</div>
            </div>
            <p className="testimonial-text">
              "Vision Play Media turned my $500 investment into a $50K/month business in just 8 months!"
            </p>
            <div className="testimonial-author">- Sarah Chen, Ecommerce Entrepreneur</div>
          </div>
        </motion.div>
      </div>

      {/* Video Modal */}
      {isVideoPlaying && (
        <motion.div
          className="video-modal"
          initial={{ opacity: 0 }}
          animate={{ opacity: 1 }}
          exit={{ opacity: 0 }}
        >
          <div className="video-content">
            <button 
              className="close-video"
              onClick={() => setIsVideoPlaying(false)}
            >
              ×
            </button>
            <div className="video-placeholder">
              <div className="video-icon">🎥</div>
              <h3>Success Story Video</h3>
              <p>Watch how we helped Sarah build her ecommerce empire from scratch!</p>
              <div className="video-duration">3:45</div>
            </div>
          </div>
        </motion.div>
      )}
    </section>
  );
};

// Floating Action Button Component
const FloatingActionButton = () => {
  const [isExpanded, setIsExpanded] = useState(false);

  return (
    <div className="fab-container">
      <motion.button
        className="fab-main"
        onClick={() => setIsExpanded(!isExpanded)}
        whileHover={{ scale: 1.1 }}
        whileTap={{ scale: 0.9 }}
      >
        <span className="fab-icon">💬</span>
      </motion.button>
      
      <motion.div
        className="fab-options"
        initial={{ opacity: 0, scale: 0 }}
        animate={{ 
          opacity: isExpanded ? 1 : 0,
          scale: isExpanded ? 1 : 0
        }}
        transition={{ duration: 0.3 }}
      >
        <a href="tel:+14165550123" className="fab-option" title="Call Us">
          📞
        </a>
        <a href="mailto:hello@visionplaymedia.com" className="fab-option" title="Email Us">
          📧
        </a>
        <a href="#contact" className="fab-option" title="Get Quote">
          💰
        </a>
      </motion.div>
    </div>
  );
};

// Enhanced Services Section with Hover Effects
const ServicesSection = () => {
  const services = [
    {
      icon: <ShoppingCart className="service-icon" />,
      title: "eBay Store Setup",
                      description: "Get your eBay business running quickly with our proven setup process",
      features: ["Professional store design", "SEO-optimized listings", "Inventory management", "Analytics dashboard"],
      price: "From $497",
      popular: true,
      gradient: "linear-gradient(135deg, #3b82f6, #1d4ed8)"
    },
    {
      icon: <Globe className="service-icon" />,
      title: "Custom Online Stores",
      description: "Bespoke ecommerce websites that convert visitors into customers",
      features: ["Shopify/WooCommerce", "Payment integration", "Mobile-first design", "Conversion optimization"],
      price: "From $1,997",
      popular: false,
      gradient: "linear-gradient(135deg, #8b5cf6, #7c3aed)"
    },
    {
      icon: <Truck className="service-icon" />,
      title: "Canadian Shipping Solutions",
      description: "Streamlined shipping brokerage for Canadian ecommerce businesses",
      features: ["Customs clearance", "Multi-carrier options", "Real-time tracking", "Cost optimization"],
      price: "From $297",
      popular: false,
      gradient: "linear-gradient(135deg, #06b6d4, #0891b2)"
    },
    {
      icon: <TrendingUp className="service-icon" />,
      title: "Store Optimization",
      description: "Boost your existing store's performance and conversions",
      features: ["Conversion rate optimization", "SEO & marketing", "Analytics & reporting", "Performance tuning"],
      price: "From $397",
      popular: false,
      gradient: "linear-gradient(135deg, #10b981, #059669)"
    }
  ];

  return (
    <section id="services" className="services-section">
      <div className="container">
        <div className="section-title">
          <motion.div
            className="title-badge"
            initial={{ opacity: 0, y: 20 }}
            whileInView={{ opacity: 1, y: 0 }}
            viewport={{ once: true }}
            transition={{ duration: 0.6 }}
          >
            <Zap className="badge-icon" />
            <span>Our Services</span>
          </motion.div>
          <motion.h2
            initial={{ opacity: 0, y: 30 }}
            whileInView={{ opacity: 1, y: 0 }}
            viewport={{ once: true }}
            transition={{ duration: 0.6, delay: 0.1 }}
          >
            Choose Your Path to <span className="highlight">Ecommerce Success</span>
          </motion.h2>
          <motion.p
            initial={{ opacity: 0, y: 20 }}
            whileInView={{ opacity: 1, y: 0 }}
            viewport={{ once: true }}
            transition={{ duration: 0.6, delay: 0.2 }}
          >
            From eBay beginners to established businesses, we have the perfect solution for your needs
          </motion.p>
        </div>
        
        <div className="services-grid">
          {services.map((service, index) => (
            <motion.div
              key={index}
              className={`service-card ${service.popular ? 'popular' : ''}`}
              initial={{ opacity: 0, y: 50 }}
              whileInView={{ opacity: 1, y: 0 }}
              viewport={{ once: true }}
              transition={{ duration: 0.6, delay: index * 0.1 }}
              whileHover={{ y: -10, scale: 1.02 }}
              style={{
                '--service-gradient': service.gradient
              }}
            >
              {service.popular && (
                <motion.div
                  className="popular-badge"
                  initial={{ scale: 0, rotate: -180 }}
                  animate={{ scale: 1, rotate: 0 }}
                  transition={{ duration: 0.5, delay: 0.3 }}
                >
                  <Star className="badge-icon" />
                  <span>Most Popular</span>
                </motion.div>
              )}
              
              <div className="service-icon-wrapper">
                {service.icon}
              </div>
              
              <h3>{service.title}</h3>
              <p>{service.description}</p>
              
              <div className="service-price">{service.price}</div>
              
              <ul className="service-features">
                {service.features.map((feature, idx) => (
                  <motion.li
                    key={idx}
                    initial={{ opacity: 0, x: -20 }}
                    whileInView={{ opacity: 1, x: 0 }}
                    viewport={{ once: true }}
                    transition={{ duration: 0.4, delay: 0.5 + idx * 0.1 }}
                  >
                    <CheckCircle className="feature-icon" />
                    {feature}
                  </motion.li>
                ))}
              </ul>
              
              <motion.a
                href="#contact"
                className="service-cta"
                whileHover={{ scale: 1.05 }}
                whileTap={{ scale: 0.95 }}
              >
                Get Started
                <ArrowRight className="cta-icon" />
              </motion.a>
            </motion.div>
          ))}
        </div>
        

      </div>
    </section>
  );
};

// Process Section Component
const ProcessSection = () => {
  const steps = [
    {
      number: "01",
      title: "Discovery & Strategy",
      description: "We analyze your market, competitors, and goals to create a winning strategy",
      icon: <Globe className="step-icon" />,
      duration: "2-3 days"
    },
    {
      number: "02",
      title: "Store Setup & Design",
      description: "Our experts build your store with conversion-optimized design and features",
      icon: <ShoppingCart className="step-icon" />,
      duration: "5-7 days"
    },
    {
      number: "03",
      title: "Launch & Optimization",
      description: "We launch your store and continuously optimize for maximum performance",
      icon: <TrendingUp className="step-icon" />,
      duration: "Ongoing"
    }
  ];

  return (
    <section id="process" className="process-section">
      <div className="container">
        <div className="section-title">
          <motion.div
            className="title-badge"
            initial={{ opacity: 0, y: 20 }}
            whileInView={{ opacity: 1, y: 0 }}
            viewport={{ once: true }}
            transition={{ duration: 0.6 }}
          >
            <Clock className="badge-icon" />
            <span>Our Process</span>
          </motion.div>
          <motion.h2
            initial={{ opacity: 0, y: 30 }}
            whileInView={{ opacity: 1, y: 0 }}
            viewport={{ once: true }}
            transition={{ duration: 0.6, delay: 0.1 }}
          >
            From Idea to <span className="highlight">Profitable Store</span> in 10 Days
          </motion.h2>
          <motion.p
            initial={{ opacity: 0, y: 20 }}
            whileInView={{ opacity: 1, y: 0 }}
            viewport={{ once: true }}
            transition={{ duration: 0.6, delay: 0.2 }}
          >
            Our proven 3-step process has helped hundreds of entrepreneurs launch successful online businesses
          </motion.p>
        </div>
        
        <div className="process-steps">
          {steps.map((step, index) => (
            <motion.div
              key={index}
              className="process-step"
              initial={{ opacity: 0, x: index % 2 === 0 ? -50 : 50 }}
              whileInView={{ opacity: 1, x: 0 }}
              viewport={{ once: true }}
              transition={{ duration: 0.8, delay: index * 0.2 }}
            >
              <div className="step-number">{step.number}</div>
              <div className="step-icon-wrapper">
                {step.icon}
              </div>
              <h3>{step.title}</h3>
              <p>{step.description}</p>
              <div className="step-duration">{step.duration}</div>
            </motion.div>
          ))}
        </div>
        
        <motion.div
          className="process-cta"
          initial={{ opacity: 0, y: 30 }}
          whileInView={{ opacity: 1, y: 0 }}
          viewport={{ once: true }}
          transition={{ duration: 0.8, delay: 0.6 }}
        >
          <h3>Ready to Start Your Ecommerce Journey?</h3>
          <p>Join hundreds of successful entrepreneurs who trusted us with their online business</p>
          <a href="#contact" className="btn btn-primary">
            <span>Start Building Now</span>
            <ArrowRight className="btn-icon" />
          </a>
        </motion.div>
      </div>
    </section>
  );
};

// Results Section Component
const ResultsSection = () => {
  const testimonials = [
    {
      name: "Sarah Chen",
      business: "Fashion Boutique Owner",
      image: "👩‍💼",
      quote: "Vision Play Media transformed my small clothing business into a $50K/month online empire. Their eBay setup was incredible!",
      results: "Revenue: $0 → $50K/month"
    },
    {
      name: "Mike Rodriguez",
      business: "Electronics Reseller",
      image: "👨‍💻",
      quote: "I was struggling with my eBay store until they optimized it. Now I'm making $15K/month consistently.",
      results: "Sales: 50 → 500+ items/month"
    },
    {
      name: "Lisa Thompson",
      business: "Handmade Crafts",
      image: "👩‍🎨",
      quote: "They built my Shopify store from scratch. The conversion rate optimization increased my sales by 300%!",
      results: "Conversions: 2% → 8%"
    }
  ];

  return (
    <section id="results" className="results-section">
      <div className="container">
        <div className="section-title">
          <motion.div
            className="title-badge"
            initial={{ opacity: 0, y: 20 }}
            whileInView={{ opacity: 1, y: 0 }}
            viewport={{ once: true }}
            transition={{ duration: 0.6 }}
          >
            <Award className="badge-icon" />
            <span>Success Stories</span>
          </motion.div>
          <motion.h2
            initial={{ opacity: 0, y: 30 }}
            whileInView={{ opacity: 1, y: 0 }}
            viewport={{ once: true }}
            transition={{ duration: 0.6, delay: 0.1 }}
          >
            Real Results from <span className="highlight">Real Entrepreneurs</span>
          </motion.h2>
          <motion.p
            initial={{ opacity: 0, y: 20 }}
            whileInView={{ opacity: 1, y: 0 }}
            viewport={{ once: true }}
            transition={{ duration: 0.6, delay: 0.2 }}
          >
            See how our clients transformed their businesses with our ecommerce solutions
          </motion.p>
        </div>
        
        <div className="testimonials-grid">
          {testimonials.map((testimonial, index) => (
            <motion.div
              key={index}
              className="testimonial-card"
              initial={{ opacity: 0, y: 50 }}
              whileInView={{ opacity: 1, y: 0 }}
              viewport={{ once: true }}
              transition={{ duration: 0.6, delay: index * 0.1 }}
              whileHover={{ y: -5 }}
            >
              <div className="testimonial-image">
                <span>{testimonial.image}</span>
              </div>
              <div className="testimonial-content">
                <p className="testimonial-quote">"{testimonial.quote}"</p>
                <div className="testimonial-author">
                  <h4>{testimonial.name}</h4>
                  <span>{testimonial.business}</span>
                </div>
                <div className="testimonial-results">
                  <TrendingUp className="results-icon" />
                  <span>{testimonial.results}</span>
                </div>
              </div>
            </motion.div>
          ))}
        </div>
        
        <motion.div
          className="results-stats"
          initial={{ opacity: 0, y: 30 }}
          whileInView={{ opacity: 1, y: 0 }}
          viewport={{ once: true }}
          transition={{ duration: 0.8, delay: 0.4 }}
        >
          <div className="stat-card">
            <DollarSign className="stat-icon" />
            <span className="stat-number">$2.5M+</span>
            <span className="stat-label">Total Revenue Generated</span>
          </div>
          <div className="stat-card">
            <Users className="stat-icon" />
            <span className="stat-number">500+</span>
            <span className="stat-label">Successful Entrepreneurs</span>
          </div>
          <div className="stat-card">
            <Star className="stat-icon" />
            <span className="stat-number">98%</span>
            <span className="stat-label">Client Satisfaction Rate</span>
          </div>
        </motion.div>
      </div>
    </section>
  );
};

// Contact Section Component
const ContactSection = () => {
  const [formData, setFormData] = useState({
    name: '',
    email: '',
    phone: '',
    business: '',
    service: '',
    budget: '',
    message: ''
  });

  const handleSubmit = (e) => {
    e.preventDefault();
    console.log('Form submitted:', formData);
  };

  const handleChange = (e) => {
    setFormData({
      ...formData,
      [e.target.name]: e.target.value
    });
  };

  return (
    <section id="contact" className="contact-section">
      <div className="container">
        <div className="section-title">
          <motion.div
            className="title-badge"
            initial={{ opacity: 0, y: 20 }}
            whileInView={{ opacity: 1, y: 0 }}
            viewport={{ once: true }}
            transition={{ duration: 0.6 }}
          >
            <Phone className="badge-icon" />
            <span>Get Started</span>
          </motion.div>
          <motion.h2
            initial={{ opacity: 0, y: 30 }}
            whileInView={{ opacity: 1, y: 0 }}
            viewport={{ once: true }}
            transition={{ duration: 0.6, delay: 0.1 }}
          >
            Ready to Build Your <span className="highlight">Dream Store?</span>
          </motion.h2>
          <motion.p
            initial={{ opacity: 0, y: 20 }}
            whileInView={{ opacity: 1, y: 0 }}
            viewport={{ once: true }}
            transition={{ duration: 0.6, delay: 0.2 }}
          >
            Let's discuss your project and create a custom plan to launch your ecommerce success
          </motion.p>
        </div>
        
        <div className="contact-content">
          <motion.div
            className="contact-info"
            initial={{ opacity: 0, x: -50 }}
            whileInView={{ opacity: 1, x: 0 }}
            viewport={{ once: true }}
            transition={{ duration: 0.8 }}
          >
            <h3>Let's Talk Business</h3>
            <p>Schedule a free consultation call to discuss your ecommerce goals and see how we can help you succeed.</p>
            
            <div className="contact-methods">
              <div className="contact-method">
                <div className="contact-icon">
                  <Phone className="icon" />
                </div>
                <div className="contact-details">
                  <h4>Call Us</h4>
                  <p>+1 (416) 555-0123</p>
                  <span>Mon-Fri: 9AM-6PM EST</span>
                </div>
              </div>
              
              <div className="contact-method">
                <div className="contact-icon">
                  <Mail className="icon" />
                </div>
                <div className="contact-details">
                  <h4>Email Us</h4>
                  <p>hello@visionplaymedia.com</p>
                  <span>Response within 2 hours</span>
                </div>
              </div>
              
              <div className="contact-method">
                <div className="contact-icon">
                  <MapPin className="icon" />
                </div>
                <div className="contact-details">
                  <h4>Visit Us</h4>
                  <p>Toronto, Ontario, Canada</p>
                  <span>Virtual meetings available</span>
                </div>
              </div>
            </div>
            
            <div className="contact-guarantee">
              <Shield className="guarantee-icon" />
              <div>
                <h4>Quality Guarantee</h4>
                <p>We're committed to delivering exceptional results that exceed your expectations.</p>
              </div>
            </div>
          </motion.div>
          
          <motion.form
            className="contact-form"
            initial={{ opacity: 0, x: 50 }}
            whileInView={{ opacity: 1, x: 0 }}
            viewport={{ once: true }}
            transition={{ duration: 0.8 }}
            onSubmit={handleSubmit}
          >
            <div className="form-header">
              <h3>Free Consultation Form</h3>
              <p>Fill out this form and we'll get back to you within 2 hours</p>
            </div>
            
            <div className="form-grid">
              <div className="form-group">
                <label htmlFor="name">Full Name *</label>
                <input 
                  type="text" 
                  id="name" 
                  name="name" 
                  value={formData.name}
                  onChange={handleChange}
                  placeholder="Your full name" 
                  required 
                />
              </div>
              
              <div className="form-group">
                <label htmlFor="email">Email Address *</label>
                <input 
                  type="email" 
                  id="email" 
                  name="email" 
                  value={formData.email}
                  onChange={handleChange}
                  placeholder="your.email@example.com" 
                  required 
                />
              </div>
              
              <div className="form-group">
                <label htmlFor="phone">Phone Number</label>
                <input 
                  type="tel" 
                  id="phone" 
                  name="phone" 
                  value={formData.phone}
                  onChange={handleChange}
                  placeholder="+1 (555) 123-4567" 
                />
              </div>
              
              <div className="form-group">
                <label htmlFor="business">Business Name</label>
                <input 
                  type="text" 
                  id="business" 
                  name="business" 
                  value={formData.business}
                  onChange={handleChange}
                  placeholder="Your business name" 
                />
              </div>
              
              <div className="form-group">
                <label htmlFor="service">Service Interest *</label>
                <select 
                  id="service" 
                  name="service" 
                  value={formData.service}
                  onChange={handleChange}
                  required
                >
                  <option value="">Select a service</option>
                  <option value="ebay-store">eBay Store Setup</option>
                  <option value="custom-store">Custom Online Store</option>
                  <option value="shipping-brokerage">Shipping Brokerage</option>
                  <option value="optimization">Store Optimization</option>
                  <option value="consultation">General Consultation</option>
                </select>
              </div>
              
              <div className="form-group">
                <label htmlFor="budget">Budget Range</label>
                <select 
                  id="budget" 
                  name="budget" 
                  value={formData.budget}
                  onChange={handleChange}
                >
                  <option value="">Select budget range</option>
                  <option value="500-1000">$500 - $1,000</option>
                  <option value="1000-2500">$1,000 - $2,500</option>
                  <option value="2500-5000">$2,500 - $5,000</option>
                  <option value="5000+">$5,000+</option>
                </select>
              </div>
              
              <div className="form-group full-width">
                <label htmlFor="message">Tell Us About Your Project *</label>
                <textarea 
                  id="message" 
                  name="message" 
                  value={formData.message}
                  onChange={handleChange}
                  placeholder="Describe your ecommerce goals, current situation, and what you'd like to achieve..." 
                  rows="4"
                  required
                ></textarea>
              </div>
            </div>
            
            <button type="submit" className="submit-btn">
              <span>Get Free Consultation</span>
              <ArrowRight className="btn-icon" />
            </button>
            
            <p className="form-note">
              By submitting this form, you agree to receive communications from Vision Play Media. 
              We respect your privacy and will never share your information.
            </p>
          </motion.form>
        </div>
      </div>
    </section>
  );
};

// Footer Component
const Footer = () => {
  return (
    <footer className="footer">
      <div className="container">
        <div className="footer-content">
          <div className="footer-section">
            <div className="footer-logo">
              <div className="logo-icon">🚀</div>
              <div>
                <h3>Vision Play Media</h3>
                <p>Your ecommerce success partner</p>
              </div>
            </div>
            <p>We help entrepreneurs build profitable online businesses through strategic ecommerce development and optimization.</p>
          </div>
          
          <div className="footer-section">
            <h3>Services</h3>
            <ul className="footer-links">
              <li><a href="#services">eBay Store Setup</a></li>
              <li><a href="#services">Custom Online Stores</a></li>
              <li><a href="#services">Shipping Brokerage</a></li>
              <li><a href="#services">Store Optimization</a></li>
              <li><a href="#services">Ecommerce Consulting</a></li>
            </ul>
          </div>
          
          <div className="footer-section">
            <h3>Company</h3>
            <ul className="footer-links">
              <li><a href="#about">About Us</a></li>
              <li><a href="#process">Our Process</a></li>
              <li><a href="#results">Success Stories</a></li>
              <li><a href="#contact">Contact</a></li>
              <li><a href="/admin">Admin Panel</a></li>
            </ul>
          </div>
          
          <div className="footer-section">
            <h3>Connect With Us</h3>
            <div className="social-links">
              <a href="#" className="social-link" aria-label="Facebook">📘</a>
              <a href="#" className="social-link" aria-label="Twitter">🐦</a>
              <a href="#" className="social-link" aria-label="LinkedIn">💼</a>
              <a href="#" className="social-link" aria-label="Instagram">📸</a>
            </div>
            <div className="footer-contact">
              <p>📧 hello@visionplaymedia.com</p>
              <p>📞 +1 (416) 555-0123</p>
            </div>
          </div>
        </div>
        
        <div className="footer-bottom">
          <p>&copy; 2024 Vision Play Media. All rights reserved. | <a href="#">Privacy Policy</a> | <a href="#">Terms of Service</a></p>
        </div>
      </div>
    </footer>
  );
};

// Main App Component
function App() {
  const [activeSection, setActiveSection] = useState('home');

  useEffect(() => {
    const handleScroll = () => {
      const sections = ['home', 'services', 'process', 'results', 'contact'];
      const scrollPosition = window.scrollY + 100;

      for (let i = sections.length - 1; i >= 0; i--) {
        const element = document.getElementById(sections[i]);
        if (element && element.offsetTop <= scrollPosition) {
          setActiveSection(sections[i]);
          break;
        }
      }
    };

    window.addEventListener('scroll', handleScroll);
    return () => window.removeEventListener('scroll', handleScroll);
  }, []);

  const scrollToSection = (sectionId) => {
    const element = document.getElementById(sectionId);
    if (element) {
      element.scrollIntoView({ behavior: 'smooth' });
    }
  };

  return (
    <div className="App">
      <ProgressBar />
      
      <Header activeSection={activeSection} scrollToSection={scrollToSection} />
      <HeroSection />
      <ServicesSection />
      <ProcessSection />
      <ResultsSection />
      <ContactSection />
      <Footer />
      
      <FloatingActionButton />
    </div>
  );
}

export default App;
