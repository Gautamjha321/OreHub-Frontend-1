"use client";

import React, { useState, useEffect } from 'react';
import axios from 'axios';
import { FaPlus, FaMinus } from 'react-icons/fa6';
import { Spin } from 'antd';

interface FAQ {
  id: number;
  question: string;
  answer: string;
}

const FAQAccordion = () => {
  const [faqs, setFaqs] = useState<FAQ[]>([]);
  const [activeIndex, setActiveIndex] = useState<number | null>(0);
  const [loading, setLoading] = useState(true);

  useEffect(() => {
    const fetchFaqs = async () => {
      try {
        const API_URL = process.env.NEXT_PUBLIC_API_URL || "http://127.0.0.1:8000/api";
        const response = await axios.get(`${API_URL}/faq`);
        if (Array.isArray(response.data) && response.data.length > 0) {
          setFaqs(response.data);
        }
      } catch (error) {
        console.error("Error fetching FAQs:", error);
      } finally {
        setLoading(false);
      }
    };
    fetchFaqs();
  }, []);

  const toggleFAQ = (index: number) => {
    setActiveIndex(activeIndex === index ? null : index);
  };

  // Display fallback FAQs if backend has none
  const displayFaqs: FAQ[] = faqs.length > 0 ? faqs : [
    { id: 1, question: "Global Reach", answer: "We export to over 20 countries worldwide with specialized logistics and international shipping partnerships to ensure timely delivery. Sed quia consequuntur magni dolores eos qui ratione voluptatem sequi nesciunt." },
    { id: 2, question: "How do you ensure quality?", answer: "Our ore undergoes rigorous testing at certified laboratories to meet ISO standards. Every shipment is accompanied by a detailed certificate of analysis." },
    { id: 3, question: "Do you offer customized blends?", answer: "Yes, we can provide specific chemical compositions and particle size distributions as per your specific furnace requirements." },
    { id: 4, question: "What are your payment terms?", answer: "We offer flexible payment options including LC (Letter of Credit) and standard bank transfers, tailored to our long-term partners." }
  ];

  if (loading) {
    return (
      <div style={{ display: 'flex', justifyContent: 'center', padding: '40px' }}>
        <Spin size="large" />
      </div>
    );
  }

  return (
    <div style={{ maxWidth: "900px", margin: "0 auto", width: "100%" }}>
      <div style={{ display: "flex", flexDirection: "column", gap: "12px" }}>
        {displayFaqs.map((faq, i) => (
          <div
            key={faq.id}
            style={{
              backgroundColor: "rgba(255,255,255,0.93)",
              borderRadius: "8px",
              overflow: "hidden",
              transition: "all 0.3s ease",
              boxShadow: activeIndex === i ? '0 8px 20px rgba(0,0,0,0.3)' : '0 2px 8px rgba(0,0,0,0.2)',
            }}
          >
            <button
              onClick={() => toggleFAQ(i)}
              style={{
                width: "100%",
                display: "flex",
                justifyContent: "space-between",
                alignItems: "center",
                padding: "20px 25px",
                textAlign: "left",
                background: "none",
                border: "none",
                cursor: "pointer",
              }}
            >
              <h4 style={{
                margin: 0,
                fontSize: "17px",
                fontWeight: 600,
                color: activeIndex === i ? '#000825' : '#333',
                transition: "color 0.3s ease",
              }}>
                {faq.question}
              </h4>
              <div style={{
                width: "28px",
                height: "28px",
                backgroundColor: activeIndex === i ? "#0008B2" : "transparent",
                border: `2px solid ${activeIndex === i ? "#0008B2" : "#999"}`,
                borderRadius: "50%",
                display: "flex",
                alignItems: "center",
                justifyContent: "center",
                flexShrink: 0,
                marginLeft: "15px",
                transition: "all 0.3s ease",
              }}>
                {activeIndex === i
                  ? <FaMinus size={10} color="#fff" />
                  : <FaPlus size={10} color="#999" />
                }
              </div>
            </button>

            <div style={{
              maxHeight: activeIndex === i ? '400px' : '0',
              overflow: "hidden",
              transition: "max-height 0.35s ease",
            }}>
              <div style={{ padding: "0 25px 22px 25px", color: "#555", lineHeight: "1.7", fontSize: "14px", borderTop: "1px solid #eee" }}>
                <div style={{ paddingTop: "14px" }}>
                  {faq.answer}
                </div>
              </div>
            </div>
          </div>
        ))}
      </div>
    </div>
  );
};

export default FAQAccordion;
