"""
Punto de entrada: entrenamiento de red neuronal para riesgo de IoC (Cibersafe).

Uso (desde la carpeta ``python/``):
    python -m venv .venv
    .venv\\Scripts\\activate
    pip install -r requirements.txt
    python train.py
"""
from __future__ import annotations

import argparse
import sys
from pathlib import Path

import torch
import torch.nn as nn
import torch.optim as optim

if __name__ == "__main__" and __package__ is None:
    sys.path.insert(0, str(Path(__file__).resolve().parent))

from cibersafe_ml.config import TrainConfig
from cibersafe_ml.dataset import build_loaders
from cibersafe_ml.engine import evaluate, save_metrics, train_one_epoch
from cibersafe_ml.model import IocRiskMLP


def parse_args() -> argparse.Namespace:
    p = argparse.ArgumentParser(description="Entrenar IocRiskMLP (Cibersafe)")
    p.add_argument("--epochs", type=int, default=None, help="Sobrescribe épocas")
    p.add_argument("--lr", type=float, default=None, help="Sobrescribe learning rate")
    p.add_argument("--device", type=str, default=None, help="cpu o cuda")
    return p.parse_args()


def main() -> None:
    args = parse_args()
    config = TrainConfig()
    if args.epochs is not None:
        config.epochs = args.epochs
    if args.lr is not None:
        config.learning_rate = args.lr
    if args.device is not None:
        config.device = args.device

    if config.device == "cuda" and torch.cuda.is_available():
        device = torch.device("cuda")
    elif config.device == "cuda":
        print("CUDA no disponible; usando CPU.")
        device = torch.device("cpu")
    else:
        device = torch.device(config.device)

    train_loader, val_loader, scaler, n_features = build_loaders(config)
    model = IocRiskMLP(
        n_features=n_features,
        hidden_sizes=config.hidden_sizes,
        dropout=config.dropout,
    ).to(device)

    criterion = nn.CrossEntropyLoss()
    optimizer = optim.AdamW(
        model.parameters(),
        lr=config.learning_rate,
        weight_decay=config.weight_decay,
    )

    best_f1 = -1.0
    history: list[dict] = []

    for epoch in range(1, config.epochs + 1):
        tr_loss = train_one_epoch(model, train_loader, optimizer, criterion, device)
        val_loss, metrics = evaluate(model, val_loader, criterion, device)
        row = {
            "epoch": epoch,
            "train_loss": tr_loss,
            "val_loss": val_loss,
            **metrics,
        }
        history.append(row)
        if metrics["f1_macro"] >= best_f1:
            best_f1 = metrics["f1_macro"]
        print(
            f"Época {epoch:03d}/{config.epochs} | "
            f"train_loss={tr_loss:.4f} val_loss={val_loss:.4f} | "
            f"acc={metrics['accuracy']:.4f} f1={metrics['f1_macro']:.4f}"
        )

    config.artifacts_dir.mkdir(parents=True, exist_ok=True)
    weights_path = config.artifacts_dir / "ioc_risk_mlp.pt"
    torch.save(
        {
            "model_state": model.state_dict(),
            "config": {
                "feature_columns": list(config.feature_columns),
                "label_column": config.label_column,
                "hidden_sizes": list(config.hidden_sizes),
                "dropout": config.dropout,
                "n_features": n_features,
            },
            "scaler_mean": scaler.mean_.tolist(),
            "scaler_scale": scaler.scale_.tolist(),
        },
        weights_path,
    )

    _, final_metrics = evaluate(model, val_loader, criterion, device)
    save_metrics(
        config.artifacts_dir / "metrics.json",
        {
            "final_val_metrics": final_metrics,
            "epochs": config.epochs,
            "device": str(device),
            "weights": str(weights_path.resolve()),
        },
    )
    print(f"Artefactos guardados en: {config.artifacts_dir.resolve()}")


if __name__ == "__main__":
    main()
