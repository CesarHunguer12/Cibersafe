from __future__ import annotations

import json
from pathlib import Path
from typing import Any

import numpy as np
import torch
import torch.nn as nn
from sklearn.metrics import accuracy_score, f1_score, precision_score, recall_score
from torch.utils.data import DataLoader


def train_one_epoch(
    model: nn.Module,
    loader: DataLoader,
    optimizer: torch.optim.Optimizer,
    criterion: nn.Module,
    device: torch.device,
) -> float:
    model.train()
    losses: list[float] = []
    for xb, yb in loader:
        xb = xb.to(device)
        yb = yb.to(device)
        optimizer.zero_grad(set_to_none=True)
        logits = model(xb)
        loss = criterion(logits, yb)
        loss.backward()
        optimizer.step()
        losses.append(float(loss.item()))
    return float(np.mean(losses)) if losses else 0.0


@torch.no_grad()
def evaluate(
    model: nn.Module,
    loader: DataLoader,
    criterion: nn.Module,
    device: torch.device,
) -> tuple[float, dict[str, float]]:
    model.eval()
    losses: list[float] = []
    all_y: list[int] = []
    all_pred: list[int] = []
    for xb, yb in loader:
        xb = xb.to(device)
        yb = yb.to(device)
        logits = model(xb)
        loss = criterion(logits, yb)
        losses.append(float(loss.item()))
        pred = logits.argmax(dim=1)
        all_y.extend(yb.cpu().numpy().tolist())
        all_pred.extend(pred.cpu().numpy().tolist())

    metrics = {
        "accuracy": accuracy_score(all_y, all_pred),
        "precision_macro": precision_score(all_y, all_pred, average="macro", zero_division=0),
        "recall_macro": recall_score(all_y, all_pred, average="macro", zero_division=0),
        "f1_macro": f1_score(all_y, all_pred, average="macro", zero_division=0),
    }
    return float(np.mean(losses)) if losses else 0.0, metrics


def save_metrics(path: Path, payload: dict[str, Any]) -> None:
    path.parent.mkdir(parents=True, exist_ok=True)
    with path.open("w", encoding="utf-8") as f:
        json.dump(payload, f, indent=2, ensure_ascii=False)
