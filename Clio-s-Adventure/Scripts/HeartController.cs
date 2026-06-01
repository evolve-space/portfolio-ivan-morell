using System.Collections;
using System.Collections.Generic;
using UnityEngine;
using UnityEngine.UI;
using TMPro;

public class HeartController : MonoBehaviour
{

    public static HeartController instance;

    public Image h1,h2,h3;

    public Sprite heartFull, heartEmpty, heartHalf;

    public TextMeshProUGUI coinCounter;

    private void Awake() {
        instance = this;
    }

    // Start is called before the first frame update
    void Start()
    {
        updateCoinCounter();
    }

    // Update is called once per frame
    void Update()
    {
        
    }

    public void UpdateHeartDisplay() {
        switch(PlayerHealthController.instance.currentHealth) {
            case 6: 
                h1.sprite = heartFull;
                h2.sprite = heartFull;
                h3.sprite = heartFull;
                break;
            case 5:
                h1.sprite = heartFull;
                h2.sprite = heartFull;
                h3.sprite = heartHalf;
                break;
            case 4:
                h1.sprite = heartFull;
                h2.sprite = heartFull;
                h3.sprite = heartEmpty;
                break;
            case 3:
                h1.sprite = heartFull;
                h2.sprite = heartHalf;
                h3.sprite = heartEmpty;
                break;
            case 2:
                h1.sprite = heartFull;
                h2.sprite = heartEmpty;
                h3.sprite = heartEmpty;
                break;
            case 1:
                h1.sprite = heartHalf;
                h2.sprite = heartEmpty;
                h3.sprite = heartEmpty;
                break;
            case 0:
                h1.sprite = heartEmpty;
                h2.sprite = heartEmpty;
                h3.sprite = heartEmpty;
                break;
        }
    }

    public void updateCoinCounter() {
        coinCounter.text = LevelManager.instance.coinsCollected.ToString();
    }

}
