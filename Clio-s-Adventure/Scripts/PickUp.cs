using System.Collections;
using System.Collections.Generic;
using UnityEngine;

public class PickUp : MonoBehaviour
{
    public bool isCoin, isHeal;

    private bool isCollected;
   
    private void OnTriggerEnter2D(Collider2D other) {
        if(other.CompareTag("Player") && !isCollected) {
            if(isCoin) {
                LevelManager.instance.coinsCollected++;
                HeartController.instance.updateCoinCounter();
                isCollected = true;
                Destroy(gameObject);
            }

            if(isHeal) {
                if(PlayerHealthController.instance.currentHealth != PlayerHealthController.instance.maxHealth) {
                    PlayerHealthController.instance.healPlayer();
                    isCollected = true;
                    Destroy(gameObject);
                }
            }
        }
    }
}
