using System.Collections;
using System.Collections.Generic;
using UnityEngine;

public class CameraController : MonoBehaviour
{

    public Transform target;

    public Transform sky, middleBackground;

    public float minHeight, maxHeight;

    private Vector2 lastPosition;

    // Start is called before the first frame update
    void Start()
    {
        lastPosition = transform.position;
    }

    // Update is called once per frame
    void Update()
    {

        //la camara sigue al jugador x
        //transform.position = new Vector3(target.position.x, transform.position.y, transform.position.z);

        transform.position = new Vector3(target.position.x, Mathf.Clamp(target.position.y,minHeight,maxHeight),transform.position.z);

        //movimiento del fondo
        Vector2 ammountMove = new Vector2(transform.position.x - lastPosition.x, transform.position.y-lastPosition.y);

        sky.position = sky.position + new Vector3(ammountMove.x, ammountMove.y, 0f);
        middleBackground.position += new Vector3(ammountMove.x, ammountMove.y, 0f) * .5f;

        lastPosition = transform.position;

    }
}
