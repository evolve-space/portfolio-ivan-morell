using System.Collections;
using System.Collections.Generic;
using UnityEngine;

public class CheckPointController : MonoBehaviour
{

    public Vector3 spawnPoint;

    public static CheckPointController instance;

    public CheckPoint[] checkPoints;

    void Awake() {
        instance = this;
    }

    // Start is called before the first frame update
    void Start()
    {
        checkPoints = FindObjectsOfType<CheckPoint>();
        spawnPoint = PlayerController.instance.transform.position;
    }

    // Update is called once per frame
    void Update()
    {
        
    }

    public void deactivateCheckpoints() {

        for(int i = 0; i< checkPoints.Length;i++) {
            checkPoints[i].resetCheckPoint();
        }

    }

    public void setSpawnPoint(Vector3 newSpawnPoint) {
        spawnPoint = newSpawnPoint;
    }

}
