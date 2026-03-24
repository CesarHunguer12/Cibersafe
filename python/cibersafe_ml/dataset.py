from __future__ import annotations

import csv
from pathlib import Path

import numpy as np
import torch
from sklearn.model_selection import train_test_split
from sklearn.preprocessing import StandardScaler
from torch.utils.data import DataLoader, TensorDataset

from cibersafe_ml.config import TrainConfig


def _read_csv_numeric(path: Path) -> tuple[list[str], np.ndarray]:
    with path.open(newline="", encoding="utf-8") as f:
        reader = csv.reader(f)
        header = next(reader)
        rows = [[float(x) for x in row] for row in reader]
    return header, np.asarray(rows, dtype=np.float64)


def load_frame(config: TrainConfig) -> tuple[np.ndarray, np.ndarray]:
    path = config.data_csv
    if not path.is_file():
        raise FileNotFoundError(
            f"No se encontró el CSV: {path}. Coloca tus datos o usa el CSV de ejemplo."
        )
    header, data = _read_csv_numeric(path)
    col_index = {name: i for i, name in enumerate(header)}
    missing = [c for c in config.feature_columns if c not in col_index]
    if missing:
        raise ValueError(f"Faltan columnas en el CSV: {missing}")
    if config.label_column not in col_index:
        raise ValueError(f"Falta la columna de etiqueta: {config.label_column}")
    idx_features = [col_index[c] for c in config.feature_columns]
    idx_label = col_index[config.label_column]
    X = data[:, idx_features]
    y = data[:, idx_label].astype(np.int64)
    return X, y


def build_loaders(
    config: TrainConfig,
) -> tuple[DataLoader, DataLoader, StandardScaler, int]:
    X, y = load_frame(config)

    X_train, X_val, y_train, y_val = train_test_split(
        X,
        y,
        test_size=config.val_fraction,
        random_state=config.random_seed,
        stratify=y,
    )

    scaler = StandardScaler()
    X_train = scaler.fit_transform(X_train)
    X_val = scaler.transform(X_val)

    X_train_t = torch.tensor(X_train, dtype=torch.float32)
    y_train_t = torch.tensor(y_train, dtype=torch.long)
    X_val_t = torch.tensor(X_val, dtype=torch.float32)
    y_val_t = torch.tensor(y_val, dtype=torch.long)

    train_ds = TensorDataset(X_train_t, y_train_t)
    val_ds = TensorDataset(X_val_t, y_val_t)

    g = torch.Generator()
    g.manual_seed(config.random_seed)

    train_loader = DataLoader(
        train_ds,
        batch_size=config.batch_size,
        shuffle=True,
        generator=g,
    )
    val_loader = DataLoader(val_ds, batch_size=config.batch_size, shuffle=False)

    n_features = X.shape[1]
    return train_loader, val_loader, scaler, n_features
