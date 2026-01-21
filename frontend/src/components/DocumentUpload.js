import React, { useState } from 'react';
import Form from 'react-bootstrap/Form';
import Button from 'react-bootstrap/Button';
import Alert from 'react-bootstrap/Alert';
import axios from 'axios';

function DocumentUpload({ onSuccess }) {
  const [title, setTitle] = useState('');
  const [file, setFile] = useState(null);
  const [fileName, setFileName] = useState('');
  const [loading, setLoading] = useState(false);
  const [message, setMessage] = useState('');
  const [messageType, setMessageType] = useState('');
  const [dragActive, setDragActive] = useState(false);

  const handleDrag = (e) => {
    e.preventDefault();
    e.stopPropagation();
    if (e.type === 'dragenter' || e.type === 'dragover') {
      setDragActive(true);
    } else if (e.type === 'dragleave') {
      setDragActive(false);
    }
  };

  const handleDrop = (e) => {
    e.preventDefault();
    e.stopPropagation();
    setDragActive(false);

    if (e.dataTransfer.files && e.dataTransfer.files[0]) {
      const droppedFile = e.dataTransfer.files[0];
      setFile(droppedFile);
      setFileName(droppedFile.name);
      if (!title) {
        setTitle(droppedFile.name.replace(/\.[^/.]+$/, ''));
      }
    }
  };

  const handleFileSelect = (e) => {
    if (e.target.files && e.target.files[0]) {
      const selectedFile = e.target.files[0];
      setFile(selectedFile);
      setFileName(selectedFile.name);
      if (!title) {
        setTitle(selectedFile.name.replace(/\.[^/.]+$/, ''));
      }
    }
  };

  const handleSubmit = async (e) => {
    e.preventDefault();
    
    if (!file) {
      setMessage('Please select or drag a file');
      setMessageType('danger');
      return;
    }

    setMessage('');
    setMessageType('');
    setLoading(true);

    const reader = new FileReader();
    reader.onload = async (event) => {
      try {
        const content = event.target.result;
        const apiUrl = process.env.REACT_APP_API_URL || 'http://localhost:8000';
        
        // console.log('Uploading:', title || fileName);  // debug
        
        const response = await axios.post(`${apiUrl}/api/documents`, {
          title: title.trim() || fileName,
          content: content,
        });

        if (response.data.success) {
          setTitle('');
          setFile(null);
          setFileName('');
          const successMessage = response.data.message || 'Document uploaded';
          setMessage(successMessage);
          setMessageType('success');
          setTimeout(() => {
            setMessage('');
            onSuccess();
          }, 3000);
        }
      } catch (err) {
        console.error('Upload error:', err);
        let errorMsg = 'Upload failed';
        
        if (err.response?.status === 429) {
          errorMsg = 'Rate limit exceeded, try again in a bit';
        } else if (err.response?.data?.error) {
          errorMsg = err.response.data.error;
        } else if (err.message) {
          errorMsg = err.message;
        }
        
        setMessage(errorMsg);
        setMessageType('danger');
      } finally {
        setLoading(false);
      }
    };
    
    reader.readAsText(file);
  };

  return (
    <div className="document-upload-form">
      <h3 className="mb-4">Upload Document</h3>
      
      {message && (
        <Alert variant={messageType} onClose={() => setMessage('')} dismissible>
          {message}
        </Alert>
      )}

      <Form onSubmit={handleSubmit}>
        <Form.Group className="mb-3">
          <Form.Label htmlFor="title">Document Title (Optional)</Form.Label>
          <Form.Control
            id="title"
            type="text"
            placeholder="Enter document title (auto-filled from filename)"
            value={title}
            onChange={(e) => setTitle(e.target.value)}
            disabled={loading}
          />
        </Form.Group>

        <Form.Group className="mb-4">
          <Form.Label>Document File</Form.Label>
          
          {/* Drag and Drop Zone */}
          <div
            className={`border-2 border-dashed p-5 text-center rounded ${
              dragActive ? 'bg-light border-primary' : 'border-secondary'
            }`}
            style={{
              cursor: 'pointer',
              transition: 'all 0.3s ease',
              borderColor: dragActive ? '#0d6efd' : '#dee2e6',
              backgroundColor: dragActive ? '#f0f6ff' : 'transparent',
            }}
            onDragEnter={handleDrag}
            onDragLeave={handleDrag}
            onDragOver={handleDrag}
            onDrop={handleDrop}
            onClick={() => document.getElementById('fileInput').click()}
          >
            <div>
              <p className="text-muted mb-2">Drag and drop your file here</p>
              <p className="text-muted small mb-0">or click to select a file</p>
            </div>
            
            {fileName && (
              <div className="mt-3">
                <p className="text-success font-weight-bold">
                  Selected: {fileName}
                </p>
              </div>
            )}
          </div>

          {/* Hidden file input */}
          <Form.Control
            id="fileInput"
            type="file"
            onChange={handleFileSelect}
            disabled={loading}
            style={{ display: 'none' }}
            accept=".txt,.pdf,.doc,.docx,.md"
          />
        </Form.Group>

        <Button
          variant="primary"
          type="submit"
          disabled={loading || !file}
          className="w-100"
        >
          {loading ? 'Uploading...' : 'Upload Document'}
        </Button>
      </Form>
    </div>
  );
}

export default DocumentUpload;
