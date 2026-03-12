"use client";

import React, { useState, useEffect } from 'react';
import Image from 'next/image';
import Link from 'next/link';
import { FaChevronLeft, FaChevronRight } from 'react-icons/fa';

const slides = [
  {
    id: 1,
    image: '/images/banner.png',
    title: 'UPGRADE YOUR WORKWEAR',
    subtitle: 'UP TO 40% OFF SELECTED PRODUCTS',
    cta1: 'CONTACT US',
    cta2: 'REQUEST A QUOTE',
    featuredProduct: {
      name: 'IRON ORE CONCENTRATE',
      image: '/images/iron-4.png'
    }
  },
  {
    id: 2,
    image: '/images/iron-4.png',
    title: 'PREMIUM QUALITY MATERIALS',
    subtitle: 'DIRECT FROM THE SOURCE IN ODISHA',
    cta1: 'VIEW MATERIALS',
    cta2: 'GET ESTIMATE',
    featuredProduct: {
      name: 'IRON ORE FINES',
      image: '/images/banner.png'
    }
  }
];

const HeroSlider = () => {
  const [currentSlide, setCurrentSlide] = useState(0);

  const nextSlide = () => {
    setCurrentSlide((prev) => (prev + 1) % slides.length);
  };

  const prevSlide = () => {
    setCurrentSlide((prev) => (prev === 0 ? slides.length - 1 : prev - 1));
  };

  useEffect(() => {
    const timer = setInterval(nextSlide, 8000);
    return () => clearInterval(timer);
  }, []);

  return (
    <section className="relative h-[80vh] min-h-[600px] w-full overflow-hidden">
      {slides.map((slide, index) => (
        <div 
          key={slide.id}
          className={`absolute inset-0 transition-opacity duration-1000 ease-in-out ${index === currentSlide ? 'opacity-100 z-10' : 'opacity-0 z-0'}`}
        >
          {/* Background Image with Overlay */}
          <div className="absolute inset-0 bg-black/50 z-10" />
          <Image 
            src={slide.image} 
            alt={slide.title} 
            fill 
            className="object-cover"
            priority={index === 0}
          />

          {/* Content Container */}
          <div className="container mx-auto h-full relative z-20 flex items-center">
            <div className="grid grid-cols-1 md:grid-cols-2 w-full items-center gap-12">
              {/* Left Content */}
              <div className="space-y-6 text-white fade-in">
                <span className="text-[#FFD700] font-bold tracking-widest text-sm md:text-base border-l-4 border-[#FFD700] pl-4">
                  {slide.subtitle}
                </span>
                <h1 className="text-5xl md:text-7xl font-extrabold leading-tight">
                  {slide.title.split(' ').map((word, i) => (
                    <span key={i} className="block">{word}</span>
                  ))}
                </h1>
                <div className="flex flex-wrap gap-4 pt-4">
                  <Link href="/contact" className="px-8 py-3 bg-[#000066] text-white rounded-full font-bold uppercase tracking-wider text-sm hover:bg-[#FFD700] hover:text-[#000066] transition-all border border-[#000066]">
                    {slide.cta1}
                  </Link>
                  <Link href="/quote" className="px-8 py-3 bg-white text-[#000066] rounded-full font-bold uppercase tracking-wider text-sm hover:bg-gray-100 transition-all border border-white">
                    {slide.cta2}
                  </Link>
                </div>
              </div>

              {/* Right Featured Card (Rectangular Shape) */}
              <div className="hidden md:flex justify-end fade-in pb-12" style={{ animationDelay: '0.3s' }}>
                <div className="relative w-full max-w-[600px] h-[380px] rounded-lg overflow-hidden shadow-2xl border border-white/20 group">
                    <Image 
                      src={slide.featuredProduct.image} 
                      alt={slide.featuredProduct.name} 
                      fill
                      className="object-cover group-hover:scale-110 transition-transform duration-700" 
                    />
                    <div className="absolute bottom-0 left-0 w-full bg-black/60 backdrop-blur-sm py-4 px-4 border-t border-white/10">
                        <h3 className="text-white font-bold text-center text-2xl uppercase tracking-widest">
                          {slide.featuredProduct.name}
                        </h3>
                    </div>

                    {/* Navigation Icon inside card (Double Navigation) */}
                    <div className="absolute right-4 top-1/2 -translate-y-1/2 z-20">
                        <div className="w-10 h-10 rounded-full border border-white flex items-center justify-center text-white hover:bg-white hover:text-[#000066] transition-all cursor-pointer bg-white/10 backdrop-blur-sm">
                            <FaChevronRight size={12} />
                        </div>
                    </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      ))}

      {/* Navigation Controls */}
      <button 
        onClick={prevSlide}
        className="absolute left-10 top-1/2 -translate-y-1/2 z-30 w-12 h-12 rounded-full border border-white flex items-center justify-center text-white hover:bg-white hover:text-[#000066] transition-all bg-transparent"
      >
        <FaChevronLeft size={14} />
      </button>
      <button 
        onClick={nextSlide}
        className="absolute right-10 top-1/2 -translate-y-1/2 z-30 w-12 h-12 rounded-full border border-white flex items-center justify-center text-white hover:bg-white hover:text-[#000066] transition-all bg-transparent"
      >
        <FaChevronRight size={14} />
      </button>

      {/* Indicators */}
      <div className="absolute bottom-8 left-1/2 -translate-x-1/2 z-30 flex space-x-3">
        {slides.map((_, index) => (
          <button 
            key={index}
            onClick={() => setCurrentSlide(index)}
            className={`w-3 h-3 rounded-full transition-all ${index === currentSlide ? 'bg-[#FFD700] w-8' : 'bg-white/40'}`}
          />
        ))}
      </div>
    </section>
  );
};

export default HeroSlider;
