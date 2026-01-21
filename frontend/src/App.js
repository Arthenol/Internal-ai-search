import React, { useState } from 'react';
import Container from 'react-bootstrap/Container';
import Row from 'react-bootstrap/Row';
import Col from 'react-bootstrap/Col';
import DocumentUpload from './components/DocumentUpload';
import SearchBar from './components/SearchBar';
import ResultsList from './components/ResultsList';
import './App.css';

function App() {
  const [searchResults, setSearchResults] = useState([]);
  const [loading, setLoading] = useState(false);
  const [uploadSuccess, setUploadSuccess] = useState(false);

  const handleSearch = async (query) => {
    if (!query.trim()) return;

    setLoading(true);
    try {
      const apiUrl = process.env.REACT_APP_API_URL || 'http://localhost:8000';
      const response = await fetch(`${apiUrl}/api/search?q=${encodeURIComponent(query)}`);
      const data = await response.json();

      if (data.success) {
        setSearchResults(data.results);
      } else {
        setSearchResults([]);
      }
    } catch (error) {
      console.error('Search error:', error);
      setSearchResults([]);
    } finally {
      setLoading(false);
    }
  };

  const handleUploadSuccess = () => {
    setUploadSuccess(true);
    // hide after 3 sec
    setTimeout(() => setUploadSuccess(false), 3000);
  };

  return (
    <div className="app-container">
      <div className="header-section bg-primary text-white py-5">
        <Container>
          <h1 className="mb-2">AI Document Search</h1>
          <p className="lead">
            Search your documents with AI
          </p>
        </Container>
      </div>

      <Container className="py-5">
        <Row className="mb-5">
          <Col lg={6} className="mx-auto">
            <DocumentUpload onSuccess={handleUploadSuccess} />
            {uploadSuccess && (
              <div className="alert alert-success mt-3">
                Document uploaded successfully!
              </div>
            )}
          </Col>
        </Row>

        <Row className="mb-4">
          <Col lg={8} className="mx-auto">
            <SearchBar onSearch={handleSearch} />
          </Col>
        </Row>

        {loading && (
          <Row className="mb-4">
            <Col lg={8} className="mx-auto">
              <div className="text-center">
                <div className="spinner-border" role="status">
                  <span className="visually-hidden">Loading...</span>
                </div>
              </div>
            </Col>
          </Row>
        )}

        <Row>
          <Col lg={8} className="mx-auto">
            <ResultsList results={searchResults} />
          </Col>
        </Row>
      </Container>

      <footer className="bg-light text-center py-4 mt-5">
        <p className="text-muted mb-0">
          Internal AI Search
        </p>
      </footer>
    </div>
  );
}

export default App;
