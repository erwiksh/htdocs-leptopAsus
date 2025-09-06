import 'package:flutter/material.dart';
import 'package:item_master/homepage.dart';


void main() {
  runApp(const MyApp());
}

class MyApp extends StatelessWidget {
  const MyApp({Key? key}) : super(key: key);

  

  // This widget is the root of your application.
  @override
  Widget build(BuildContext context) {
    return MaterialApp(
      title: 'Item Master',
      theme: ThemeData(
        
        primarySwatch: Colors.grey,
      ),
      home: HomePage(),
    );
  }
}