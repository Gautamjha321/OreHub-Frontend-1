"use client";

import React, { useState, useEffect } from "react";
import axios from "axios";
import {
  Carousel,
  Layout as AntLayout,
  Collapse,
  Spin,
  Typography,
  message,
} from "antd";
import FAQAccordion from "./FAQAccordion";

const { Text } = Typography;

const testimonial = {
  dots: false,
  infinite: true,
  speed: 500,
  slidesToShow: 2,
  slidesToScroll: 2,
  autoplay: true,
  autoplaySpeed: 3000,
  responsive: [
    {
      breakpoint: 1024,
      settings: {
        slidesToShow: 2,
        slidesToScroll: 1,
      },
    },
    {
      breakpoint: 768,
      settings: {
        slidesToShow: 2,
        slidesToScroll: 2,
      },
    },
    {
      breakpoint: 600,
      settings: {
        slidesToShow: 1,
        slidesToScroll: 1,
      },
    },
  ],
};

const TestimonialSlider = () => {
  const onChange = (currentSlide: number) => {
    // console.log("Slide changed to:", currentSlide);
  };

  const [testimonials, setTestimonials] = useState<any[]>([]);
  const [loadingTestimonials, setLoadingTestimonials] = useState(true);
  const [errorTestimonials, setErrorTestimonials] = useState<string | null>(null);
  const [expanded, setExpanded] = useState<Record<number, boolean>>({});

  useEffect(() => {
    const fetchTestimonials = async (retries = 3) => {
      try {
        setLoadingTestimonials(true);
        const BACKEND_URL = process.env.NEXT_PUBLIC_API_URL?.replace('/api', '') || "http://127.0.0.1:8000";
        const API_URL = process.env.NEXT_PUBLIC_API_URL || "http://127.0.0.1:8000/api";
        const response = await axios.get(`${API_URL}/testimonials`);

        const formattedTestimonials = response.data.map((item: any) => ({
          id: item.id,
          name: item.name,
          designation: item.designation,
          company: item.company,
          testimonial: item.testimonial,
          image: item.image ? `${BACKEND_URL}/images/logos/${item.image}` : `/images/user-1.png`,
        }));

        setTestimonials(formattedTestimonials);
      } catch (err: any) {
        if (retries > 0) {
          console.warn(
            `Retrying fetchTestimonials... Attempts left: ${retries}`,
          );
          return fetchTestimonials(retries - 1);
        }
        setErrorTestimonials(err.message || "Failed to fetch testimonials");
        message.error("Failed to load testimonials. Please try again later.");
      } finally {
        setLoadingTestimonials(false);
      }
    };

    fetchTestimonials();
  }, []);

  const [faqs, setFaqs] = useState<any[]>([]);
  const [loadingFaqs, setLoadingFaqs] = useState(true);
  const [errorFaqs, setErrorFaqs] = useState<string | null>(null);

  useEffect(() => {
    const fetchFaqs = async (retries = 3) => {
      try {
        setLoadingFaqs(true);
        const API_URL = process.env.NEXT_PUBLIC_API_URL || "http://127.0.0.1:8000/api";
        const response = await axios.get(`${API_URL}/fetch-faqs`);

        const formattedFaqs = response.data.map((faq: any) => ({
          key: faq.id.toString(),
          label: faq.question,
          children: <p>{faq.answer}</p>,
        }));

        setFaqs(formattedFaqs);
      } catch (err: any) {
        if (retries > 0) {
          console.warn(`Retrying fetchFaqs... Attempts left: ${retries}`);
          return fetchFaqs(retries - 1);
        }
        setErrorFaqs(err.message || "Failed to fetch FAQs");
      } finally {
        setLoadingFaqs(false);
      }
    };

    fetchFaqs();
  }, []);

  return (
    <>
      <div className="faq-wrapper" style={{
        padding: "80px 0",
        background: "linear-gradient(135deg, #000825 0%, #000E5E 50%, #000B48 100%)"
      }}>
        <AntLayout className="fixed-content" style={{ background: "transparent" }}>
          {/* FAQ Heading - Figma style */}
          <div style={{ textAlign: "center", marginBottom: "50px" }}>
            <h2 style={{ color: "#fff", fontWeight: 400, fontSize: "36px", margin: 0, fontFamily: "serif" }}>
              Frequently Asked<strong style={{ fontWeight: 900, color: "#fff" }}>Question</strong>
            </h2>
          </div>
          <FAQAccordion />
        </AntLayout>
      </div>

      <AntLayout
        className="fixed-content"
        data-aos-anchor-placement="bottom-bottom"
      >
        <div className="new--arrivals">
          <h2>What Our Customers Say</h2>
          <p className="small--text">
            Mauris ornare tellus et cursus volutpat. Praesent neque justo,
            dapibus id vestibulum nec, accumsan vitae sapien. Curabitur tempus
            tortor sit amet sapien.
          </p>
        </div>

        <div className="testimonials">
          <Carousel afterChange={onChange} {...testimonial}>
            {testimonials.map((item, index) => {
              const wordCount = item.testimonial.split(" ").length;
              const isExpanded = expanded[index];

              const displayText =
                wordCount > 30 && !isExpanded
                  ? item.testimonial.split(" ").slice(0, 16).join(" ") + "..."
                  : item.testimonial;

              return (
                <div className="testimonial--box" key={index}>
                  <img className="coat" src="/images/double-coat.png" alt="quote" loading="lazy" />
                  <p>
                    {displayText}{" "}
                    {wordCount > 30 && (
                      <span
                        onClick={() =>
                          setExpanded((prev) => ({
                            ...prev,
                            [index]: !prev[index],
                          }))
                        }
                        style={{
                          color: "#ffffff",
                          cursor: "pointer",
                          marginLeft: 5,
                          fontWeight: 500,
                          textDecoration: "none",
                        }}
                      >
                        {isExpanded ? "Read Less" : "Read More"}
                      </span>
                    )}
                  </p>
                  <div className="user">
                    <img
                      src={item.image}
                      alt={item.name}
                      loading="lazy"
                      onError={(e: any) => {
                        e.target.onerror = null; // prevent loop
                        e.target.src = "/images/user-1.png";
                      }}
                    />
                    <div>
                      <h5>{item.name}</h5>
                      <h6>
                        {item.designation}, {item.company}
                      </h6>
                    </div>
                  </div>
                </div>
              );
            })}
          </Carousel>
        </div>
      </AntLayout>
    </>
  );
};

export default TestimonialSlider;
