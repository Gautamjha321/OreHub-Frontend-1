"use client";

import React from 'react';
import Image from 'next/image';
import { FaStar, FaInfoCircle, FaCartPlus } from 'react-icons/fa';

interface ProductProps {
    title: string;
    image: string;
    price: string;
    rating: number;
    specs: {
        label: string;
        value: string;
    }[];
    status?: string;
}

const ProductCard: React.FC<ProductProps> = ({ title, image, price, rating, specs, status }) => {
  return (
    <div className="group bg-white rounded-lg overflow-hidden border border-gray-100 shadow-sm hover:shadow-xl transition-all duration-300 flex flex-col h-full relative">
      {status && (
        <span className="absolute top-4 left-4 z-10 bg-red-500 text-white text-[10px] font-bold px-2 py-1 rounded uppercase">
          {status}
        </span>
      )}
      
      {/* Product Image */}
      <div className="relative h-64 w-full bg-gray-50 overflow-hidden">
        <Image 
            src={image} 
            alt={title} 
            fill 
            className="object-cover group-hover:scale-105 transition-transform duration-500" 
        />
        <div className="absolute inset-0 bg-black/20 opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex items-center justify-center space-x-3">
             <button className="p-3 bg-white rounded-full text-[#000066] hover:bg-[#FFD700] transition-colors" title="View Details">
                <FaInfoCircle size={20} />
             </button>
             <button className="p-3 bg-[#000066] rounded-full text-white hover:bg-[#FFD700] hover:text-[#000066] transition-colors" title="Order Quote">
                <FaCartPlus size={20} />
             </button>
        </div>
      </div>

      {/* Product Info */}
      <div className="p-6 flex flex-col flex-grow">
        <div className="flex justify-between items-start mb-2">
            <h3 className="font-bold text-lg text-[#000066] leading-tight">{title}</h3>
            <div className="flex items-center text-yellow-500 text-sm">
                <FaStar />
                <span className="ml-1 text-gray-400 font-medium">({rating})</span>
            </div>
        </div>
        
        <p className="text-xl font-bold text-[#000066] mb-4">{price}<span className="text-sm font-normal text-gray-400">/Ton</span></p>

        {/* Specs Grid */}
        <div className="grid grid-cols-2 gap-y-2 gap-x-4 border-t border-gray-100 pt-4 mb-6">
            {specs.map((spec, index) => (
                <div key={index} className="flex flex-col">
                    <span className="text-[10px] text-gray-400 uppercase font-semibold">{spec.label}</span>
                    <span className="text-xs text-[#000066] font-medium">{spec.value}</span>
                </div>
            ))}
        </div>

        {/* Actions */}
        <div className="mt-auto space-y-3">
            <button className="w-full py-3 bg-[#000066] text-white rounded-full font-bold text-xs uppercase tracking-widest hover:bg-[#FFD700] hover:text-[#000066] transition-all transform hover:-translate-y-1 shadow-md hover:shadow-lg">
                ORDER A QUOTE
            </button>
            <button className="w-full py-3 bg-[#2ECC71] text-white rounded-full font-bold text-xs uppercase tracking-widest hover:bg-[#27ae60] transition-all transform hover:-translate-y-1 shadow-md hover:shadow-lg">
                ADD TO CART
            </button>
        </div>
      </div>
    </div>
  );
};

export default ProductCard;
