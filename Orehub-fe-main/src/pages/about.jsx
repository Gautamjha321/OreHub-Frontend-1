import axios from "axios";
import React, { useState, useEffect } from "react";

import {
  FaBuildingColumns,
  FaMedal,
  FaRegStar,
  FaFacebookF,
  FaXTwitter,
  FaGooglePlusG,
} from "react-icons/fa6";
import { Col, Row, Card, Carousel, Flex, Layout as AntLayout } from "antd";
import Layout from "../components/Header.jsx";
import Footer from "../components/Footer.jsx";
import AboutUs from "../assets/image/aboutus.png";
import Star from "../assets/image/star.png";
import Certified from "../assets/image/certified.png";
import Setting from "../assets/image/setting.png";
import react from "../assets/image/react.png";
import user from "../assets/image/groop-user.png";
import updated from "../assets/image/updated.png";
import Quality from "../assets/image/quality.png";
import quotationLeft from "../assets/image/left-quotation.png";
import quotationRight from "../assets/image/right-quotation.png";
import People from "../assets/image/people.png";
import professionals from "../assets/image/professionals.png";
const { Content } = AntLayout;
const { Meta } = Card;

const about = () => {
  const onChange = (currentSlide) => {
    console.log(currentSlide);
  };

  const [testimonials, setTestimonials] = useState([]);
  const [loadingTestimonials, setLoadingTestimonials] = useState(true);
  const [errorTestimonials, setErrorTestimonials] = useState(null);

  useEffect(() => {
    const fetchTestimonials = async (retries = 3) => {
      try {
        setLoadingTestimonials(true);

        const response = await axios.get("/public/api/testimonials");

        const formattedTestimonials = response.data.map((item) => ({
          id: item.id,
          name: item.name,
          designation: item.designation,
          company: item.company,
          testimonial: item.testimonial,
          image: `http://localhost:5173/src/assets/image/${item.image}`,
        }));

        setTestimonials(formattedTestimonials);
      } catch (err) {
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

  const cardData = [
    {
      img: react,
      title: "Molecular Research",
      description:
        "The year is and launches the last of that americas deep space probes and we come true.",
    },
    {
      img: user,
      title: "Dedicated Team",
      description:
        "The year is and launches the last of that americas deep space probes and we come true.",
    },
    {
      img: updated,
      title: "Updated Standards",
      description:
        "The year is and launches the last of that americas deep space probes and we come true.",
    },
    {
      img: Quality,
      title: "Quality Assurance",
      description:
        "The year is and launches the last of that americas deep space probes and we come true.",
    },
  ];

  // const Peoples = [
  //   {
  //     id: 1,
  //     text: "Lorem ipsum dolor, sit amet consectetur adipisicing elit. Quas laudantium, ex dolore optio magni repudiandae vitae et officiis necessitatibus incidunt sint architecto dicta reprehenderit illum nostrum, perspiciatis expedita. Aspernatur, fugit aut modi nulla hic at saepe suscipit, est enim atque officiis accusamus quo! Aut, quia tenetur, omnis alias et assumenda blanditiis.",
  //     name: "George Mc Mahon",
  //     role: "Co-Founder",
  //     image: People
  //   },
  //   {
  //     id: 2,
  //     text: "Lorem ipsum dolor, sit amet consectetur adipisicing elit. Quas laudantium, ex dolore optio magni repudiandae vitae et officiis necessitatibus incidunt sint architecto dicta reprehenderit illum nostrum, perspiciatis expedita. Aspernatur, fugit aut modi nulla hic at saepe suscipit, est enim atque officiis accusamus quo! Aut, quia tenetur, omnis alias et assumenda blanditiis.",
  //     name: "George Mc Mahon",
  //     role: "Co-Founder",
  //     image: People
  //   },
  //   {
  //     id: 3,
  //     text: "Lorem ipsum dolor, sit amet consectetur adipisicing elit. Quas laudantium, ex dolore optio magni repudiandae vitae et officiis necessitatibus incidunt sint architecto dicta reprehenderit illum nostrum, perspiciatis expedita. Aspernatur, fugit aut modi nulla hic at saepe suscipit, est enim atque officiis accusamus quo! Aut, quia tenetur, omnis alias et assumenda blanditiis.",
  //     name: "George Mc Mahon",
  //     role: "Co-Founder",
  //     image: People
  //   },
  //   {
  //     id: 4,
  //     text: "Lorem ipsum dolor, sit amet consectetur adipisicing elit. Quas laudantium, ex dolore optio magni repudiandae vitae et officiis necessitatibus incidunt sint architecto dicta reprehenderit illum nostrum, perspiciatis expedita. Aspernatur, fugit aut modi nulla hic at saepe suscipit, est enim atque officiis accusamus quo! Aut, quia tenetur, omnis alias et assumenda blanditiis.",
  //     name: "George Mc Mahon",
  //     role: "Co-Founder",
  //     image: People
  //   }
  // ];

  return (
    <>
      <Layout />
      <section className="banner--h5k8g63n9">
        <Content className="fixed-content">
          <div className="hero-content">
            <h1>About Us</h1>
          </div>
        </Content>
      </section>

      <Content className="fixed-content">
        <Row gutter={[16, 16]} className="about--us--section">
          <Col xs={24} sm={12} md={12} lg={12} xl={12}>
            <div>
              <img src={AboutUs} />
            </div>
          </Col>
          <Col xs={24} sm={12} md={12} lg={12} xl={12}>
            <div className="about--Us">
              <h2>About Odisha Ore Hub</h2>
              <hr className="vl-border" />
              <p>
                The year is and launches the last of americas deep space probes
                and we dreams the way we all became the Brady Bunch and you to a
                do know where you were then be to end but baby think of me once
                in a while the Brady Bunch and you to a do know where you were
                then be to end but baby think of me once in a while.
              </p>

              <p>
                The year is and launches the last of americas deep space probes
                and we dreams the way we all became the Brady Bunch and you to a
                do know where you were then be to end but baby think of me once
                in a while the Brady Bunch and you to a do know where you were
                then be to end but baby think of me once in a while.
              </p>
              <hr className="border--line" />

              <Flex className="about--icon">
                <Flex>
                  <div className="fat--icon">
                    <img src={Star} alt="Star" />
                  </div>
                  <div>
                    <p>
                      No.1 Suppliers <br /> Worldwide
                    </p>
                  </div>
                </Flex>
                <Flex>
                  <div className="fat--icon">
                    <img src={Certified} alt="Certified" />
                  </div>
                  <div>
                    <p>
                      Certified ISO <br /> 9001:2008
                    </p>
                  </div>
                </Flex>
                <Flex>
                  <div className="fat--icon">
                    <img src={Setting} alt="Setting" />
                  </div>
                  <div>
                    <p>
                      Leading Service <br /> Provider
                    </p>
                  </div>
                </Flex>
              </Flex>
            </div>
          </Col>
        </Row>

        <Row gutter={[16, 16]}>
          {cardData.map((item, index) => (
            <Col xs={24} sm={12} md={6} lg={6} xl={6} key={index}>
              <div className="card--box">
                <img src={item.img} alt={item.title} />
                <h5>{item.title}</h5>
                <p>{item.description}</p>
              </div>
            </Col>
          ))}
        </Row>
      </Content>

      <div className="people">
        <Content className="fixed-content">
          <Row gutter={[16, 16]} className="about--us--section">
            <Col xs={24} sm={20} md={20} lg={20} xl={18}>
              <h2>What People Says</h2>
              <hr className="vl-border" />

              <Carousel afterChange={onChange} autoplay={true} dots={false}>
                {testimonials.map((item, index) => (
                  <div key={index}>
                    <p>
                      <img src={quotationLeft} alt="quotationLeft" />
                      {item.testimonial}
                      <img src={quotationRight} alt="quotationRight" />
                    </p>
                    <Flex>
                      <img width={60} src={item.image} alt={item.name} />
                      <h5>
                        {item.name} <br /> {item.designation}, {item.company}
                      </h5>
                    </Flex>
                  </div>
                ))}
              </Carousel>
            </Col>
            <Col xs={24} sm={4} md={4} lg={4} xl={6}>
              <div className="excellence">
                <div>
                  <span>
                    <FaRegStar /> 30
                  </span>
                  <p>Years of Excellence</p>
                </div>
                <hr />
                <div>
                  <span>
                    <FaBuildingColumns /> 53
                  </span>
                  <p>Global Branches</p>
                </div>
                <hr />
                <div>
                  <span>
                    <FaMedal /> 48
                  </span>
                  <p>Promoted Awards</p>
                </div>
              </div>
            </Col>
          </Row>
        </Content>
      </div>

      <Content className="fixed-content">
        <div className="professionals">
          <h2>Our Professionals</h2>
          <hr className="vl-border" />
          <p>
            The year is and launches the last of americas deep space probes and
            we dreams.
          </p>
        </div>

        <Row gutter={[16, 16]}>
          <Col xs={24} sm={12} md={12} lg={6} xl={6}>
            <div className="professionals--image">
              <img src={professionals} alt="professionals" />
              <div className="sos--box">
                <h5>MIKE DUDLEY</h5>
                <p>- Chief Engineer -</p>
                <div className="sosila--icon">
                  <FaFacebookF />
                  <FaXTwitter />
                  <FaGooglePlusG />
                </div>
              </div>
            </div>
          </Col>

          <Col xs={24} sm={12} md={12} lg={6} xl={6}>
            <div className="professionals--image">
              <img src={professionals} alt="professionals" />
              <div className="sos--box">
                <h5>MIKE DUDLEY</h5>
                <p>- Chief Engineer -</p>
                <div className="sosila--icon">
                  <FaFacebookF />
                  <FaXTwitter />
                  <FaGooglePlusG />
                </div>
              </div>
            </div>
          </Col>

          <Col xs={24} sm={12} md={12} lg={6} xl={6}>
            <div className="professionals--image">
              <img src={professionals} alt="professionals" />
              <div className="sos--box">
                <h5>MIKE DUDLEY</h5>
                <p>- Chief Engineer -</p>
                <div className="sosila--icon">
                  <FaFacebookF />
                  <FaXTwitter />
                  <FaGooglePlusG />
                </div>
              </div>
            </div>
          </Col>

          <Col xs={24} sm={12} md={12} lg={6} xl={6}>
            <div className="professionals--image">
              <img src={professionals} alt="professionals" />
              <div className="sos--box">
                <h5>MIKE DUDLEY</h5>
                <p>- Chief Engineer -</p>
                <div className="sosila--icon">
                  <FaFacebookF />
                  <FaXTwitter />
                  <FaGooglePlusG />
                </div>
              </div>
            </div>
          </Col>
        </Row>
      </Content>

      <Footer />
    </>
  );
};

export default about;
