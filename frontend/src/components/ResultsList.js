import React from 'react';
import Card from 'react-bootstrap/Card';

function ResultsList({ results }) {
  if (results.length === 0) {
    return (
      <div className="text-center text-muted py-5">
        <p>No results yet</p>
      </div>
    );
  }

  return (
    <div>
      <h4 className="mb-4">
        Found {results.length} result{results.length !== 1 ? 's' : ''}
      </h4>
      {results.map((result) => (
        <Card key={result.id} className="mb-3 result-card">
          <Card.Body>
            <div className="d-flex justify-content-between align-items-start">
              <div className="flex-grow-1">
                <Card.Title className="mb-2">{result.title}</Card.Title>
                <Card.Text className="text-muted mb-2">
                  {result.content}
                </Card.Text>
              </div>
              <span className="result-similarity">
                {(result.similarity * 100).toFixed(1)}%
              </span>
            </div>
          </Card.Body>
        </Card>
      ))}
    </div>
  );
}

export default ResultsList;
