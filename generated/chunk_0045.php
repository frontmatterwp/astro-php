<?php
namespace AstroPHP\Internal\Generated;
function f1258($l0) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
do {
$t0 = $l0 + 56; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l1 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = $l0 + 52; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$l2 = unpack('V', $__astroPHP_M, $t1)[1];
$t2 = ($l1 !== $l2);
if ($t2) { break 1; }
$s0 = 0;
return $s0;
} while (false);
do {
do {
do {
do {
do {
do {
$t3 = $l1; if ($t3 < 0 || $t3 + 1 > $__astroPHP_N) __oob($t3);
$l3 = ord($__astroPHP_M[$t3]);
$t4 = ($l3 + 4294967173) & 0xFFFFFFFF;
if ($t4 === 0) { break 4; } elseif ($t4 === 1) { break 2; } elseif ($t4 === 2) { break 3; } else { break 1; }
} while (false);
$t5 = ($l3 === 60);
if ($t5) { break 5; }
} while (false);
$t6 = $l0 + 221; if ($t6 < 0 || $t6 + 1 > $__astroPHP_N) __oob($t6);
$t7 = ord($__astroPHP_M[$t6]);
if ($t7) { break 3; }
$t8 = $l0 + 60; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$l4 = unpack('V', $__astroPHP_M, $t8)[1];
$l5 = $l1;
do {
while (true) {
\AstroPHP\Internal\Budget::tick();
do {
do {
do {
$t9 = ($l4 >= $l5);
if ($t9) { break 1; }
$l3 = 0;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l6 = ($l5 + $l3) & 0xFFFFFFFF;
$t10 = ($l6 === $l2);
if ($t10) { break 6; }
$l3 = ($l3 + 1) & 0xFFFFFFFF;
$t11 = $l6; if ($t11 < 0 || $t11 + 1 > $__astroPHP_N) __oob($t11);
$t12 = (ord($__astroPHP_M[$t11])) + 1084928; if ($t12 < 0 || $t12 + 1 > $__astroPHP_N) __oob($t12);
$t13 = ((ord($__astroPHP_M[$t12])) === 0);
if ($t13) { continue 1; }
break;
}
$l3 = ($l3 + 4294967295) & 0xFFFFFFFF;
break 2;
} while (false);
$l7 = ($l5 + 32) & 0xFFFFFFFF;
$l3 = 0;
while (true) {
\AstroPHP\Internal\Budget::tick();
$t14 = ($l3 === 32);
if ($t14) { break 3; }
$l6 = ($l5 + $l3) & 0xFFFFFFFF;
$l8 = ($l3 + 1) & 0xFFFFFFFF;
$l3 = $l8;
$t15 = $l6; if ($t15 < 0 || $t15 + 1 > $__astroPHP_N) __oob($t15);
$t16 = (ord($__astroPHP_M[$t15])) + 1084928; if ($t16 < 0 || $t16 + 1 > $__astroPHP_N) __oob($t16);
$t17 = ((ord($__astroPHP_M[$t16])) === 0);
if ($t17) { continue 1; }
break;
}
$l3 = ($l8 + 4294967295) & 0xFFFFFFFF;
} while (false);
$t18 = $l0 + 56; $t19 = ($l5 + $l3) & 0xFFFFFFFF; if ($t18 < 0 || $t18 + 4 > $__astroPHP_N) __oob($t18);
$__astroPHP_M[$t18] = chr($t19 & 255); $__astroPHP_M[$t18 + 1] = chr(($t19 >> 8) & 255); $__astroPHP_M[$t18 + 2] = chr(($t19 >> 16) & 255); $__astroPHP_M[$t18 + 3] = chr(($t19 >> 24) & 255);
$s0 = 167;
return $s0;
} while (false);
$l5 = $l7;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t20 = $l0 + 56; $t21 = $l2; if ($t20 < 0 || $t20 + 4 > $__astroPHP_N) __oob($t20);
$__astroPHP_M[$t20] = chr($t21 & 255); $__astroPHP_M[$t20 + 1] = chr(($t21 >> 8) & 255); $__astroPHP_M[$t20 + 2] = chr(($t21 >> 16) & 255); $__astroPHP_M[$t20 + 3] = chr(($t21 >> 24) & 255);
$s0 = (($l2 > $l1)) ? 4294967207 : 0;
return $s0;
} while (false);
$t22 = $l0 + 221; if ($t22 < 0 || $t22 + 1 > $__astroPHP_N) __oob($t22);
$t23 = ord($__astroPHP_M[$t22]);
if ($t23) { break 2; }
$t24 = f514($l0);
$s0 = 132;
return $s0;
} while (false);
$t25 = $l0 + 221; if ($t25 < 0 || $t25 + 1 > $__astroPHP_N) __oob($t25);
$t26 = ord($__astroPHP_M[$t25]);
if ($t26) { break 1; }
$t27 = f514($l0);
$s0 = 109;
return $s0;
} while (false);
$t28 = f1305($l0);
$s0 = $t28;
return $s0;
} while (false);
do {
$t29 = f621(($l0 + 48) & 0xFFFFFFFF);
$l3 = $t29;
$t30 = (($l3 & 1) === 0);
if ($t30) { break 1; }
$l3 = $l3 >> (16 & 31);
$t31 = ((((($l3 & 223) + 4294967231) & 0xFFFFFFFF) & 255) < 26);
if ($t31) { break 1; }
do {
$l3 = (($l3 & 255) + 4294967263) & 0xFFFFFFFF;
$t32 = ($l3 > 29);
if ($t32) { break 1; }
$t33 = ((1 << ($l3 & 31)) & 0xFFFFFFFF) & 536887297;
if ($t33) { break 2; }
} while (false);
$t34 = f1306($l0);
$s0 = 167;
return $s0;
} while (false);
$t35 = f514($l0);
return 107;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f1259($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
do {
do {
do {
do {
do {
$t0 = (($l0 & 255) + 4294967147) & 0xFFFFFFFF;
if ($t0 === 0) { break 2; } elseif ($t0 === 1) { break 1; } elseif ($t0 === 2) { break 3; } elseif ($t0 === 3) { break 4; } elseif ($t0 === 4) { break 5; } else { break 1; }
} while (false);
f2953(1063889, 40, 1066680);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$s0 = (int)((((($l1 + 4294967248) & 0xFFFFFFFF) & 255) < 10));
return $s0;
} while (false);
$s0 = (int)((($l1 & 254) === 48));
return $s0;
} while (false);
$s0 = (int)((($l1 & 248) === 48));
return $s0;
} while (false);
$l0 = $l1 & 255;
return (($l0 > 96)) ? ((int)(($l0 < 103))) : ((($l0 > 64)) ? ((int)(($l0 < 71))) : ((int)((((($l1 + 4294967248) & 0xFFFFFFFF) & 255) < 10))));
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f1260($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l2 = ($__astroPHP_G0 - 32) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
$l3 = ($l1 + 48) & 0xFFFFFFFF;
$l4 = 0;
do {
while (true) {
\AstroPHP\Internal\Budget::tick();
$l5 = $l4 ^ 1;
$l6 = 0;
do {
do {
do {
while (true) {
\AstroPHP\Internal\Budget::tick();
do {
do {
do {
do {
$t0 = f758($l3);
$l4 = $t0;
$t1 = ($l4 === 4294967295);
if ($t1) { break 1; }
$t2 = f2773($l4);
$t3 = $t2;
if ($t3) { break 3; }
$l7 = $l6 & 1;
$l6 = 0;
$t4 = $l7;
if ($t4) { continue 5; }
$t5 = ((int)(($l4 === 47))) & $l5;
if ($t5) { break 2; }
$l6 = 0;
$t6 = ($l4 + 4294967205) & 0xFFFFFFFF;
if ($t6 === 0) { break 7; } elseif ($t6 === 1) { break 4; } elseif ($t6 === 2) { break 6; } else { continue 5; }
} while (false);
$t7 = $l1 + 64; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$t8 = $l1 + 56; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$t9 = $l1 + 48; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$t10 = f1261(unpack('V', $__astroPHP_M, $t7)[1], ((unpack('V', $__astroPHP_M, $t8)[1]) - (unpack('V', $__astroPHP_M, $t9)[1])) & 0xFFFFFFFF);
f306(($l1 + 152) & 0xFFFFFFFF, $t10);
break 7;
} while (false);
$t11 = $l1 + 56; if ($t11 < 0 || $t11 + 4 > $__astroPHP_N) __oob($t11);
$l5 = unpack('V', $__astroPHP_M, $t11)[1];
break 8;
} while (false);
$t12 = $l1 + 64; if ($t12 < 0 || $t12 + 4 > $__astroPHP_N) __oob($t12);
$t13 = $l1 + 56; if ($t13 < 0 || $t13 + 4 > $__astroPHP_N) __oob($t13);
$t14 = $l1 + 48; if ($t14 < 0 || $t14 + 4 > $__astroPHP_N) __oob($t14);
$t15 = f1261(unpack('V', $__astroPHP_M, $t12)[1], ((unpack('V', $__astroPHP_M, $t13)[1]) - (unpack('V', $__astroPHP_M, $t14)[1])) & 0xFFFFFFFF);
f306(($l1 + 152) & 0xFFFFFFFF, $t15);
break 5;
} while (false);
$l6 = 1;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l4 = 0;
continue 3;
} while (false);
$l4 = 1;
continue 2;
} while (false);
break;
}
$t16 = $l1 + 52; if ($t16 < 0 || $t16 + 4 > $__astroPHP_N) __oob($t16);
$l5 = unpack('V', $__astroPHP_M, $t16)[1];
$t17 = $l1 + 56; $t18 = $l5; if ($t17 < 0 || $t17 + 4 > $__astroPHP_N) __oob($t17);
$__astroPHP_M[$t17] = chr($t18 & 255); $__astroPHP_M[$t17 + 1] = chr(($t18 >> 8) & 255); $__astroPHP_M[$t17 + 2] = chr(($t18 >> 16) & 255); $__astroPHP_M[$t17 + 3] = chr(($t18 >> 24) & 255);
} while (false);
$l8 = ($l1 + 152) & 0xFFFFFFFF;
$t19 = $l1 + 48; if ($t19 < 0 || $t19 + 4 > $__astroPHP_N) __oob($t19);
$l9 = unpack('V', $__astroPHP_M, $t19)[1];
$l7 = 0;
$l3 = 0;
while (true) {
\AstroPHP\Internal\Budget::tick();
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
$t20 = $l1 + 56; if ($t20 < 0 || $t20 + 4 > $__astroPHP_N) __oob($t20);
$l4 = unpack('V', $__astroPHP_M, $t20)[1];
$t21 = $l1 + 52; if ($t21 < 0 || $t21 + 4 > $__astroPHP_N) __oob($t21);
$t22 = ($l4 === (unpack('V', $__astroPHP_M, $t21)[1]));
if ($t22) { break 1; }
do {
$t23 = $l4; if ($t23 < 0 || $t23 + 1 > $__astroPHP_N) __oob($t23);
$l6 = ord($__astroPHP_M[$t23]);
$t24 = ($l6 === 36);
if ($t24) { break 1; }
$t25 = ($l6 === 95);
if ($t25) { break 1; }
$t26 = (((($l6 + 4294967248) & 0xFFFFFFFF) & 255) < 10);
if ($t26) { break 1; }
$t27 = ((((($l6 & 223) + 4294967231) & 0xFFFFFFFF) & 255) > 25);
if ($t27) { break 2; }
} while (false);
$t28 = f514($l1);
$l4 = 1;
$t29 = ($l6 + 4294967196) & 0xFFFFFFFF;
if ($t29 === 0) { break 7; } elseif ($t29 === 1) { break 9; } elseif ($t29 === 2) { break 9; } elseif ($t29 === 3) { break 11; } elseif ($t29 === 4) { break 9; } elseif ($t29 === 5) { break 10; } elseif ($t29 === 6) { break 9; } elseif ($t29 === 7) { break 9; } elseif ($t29 === 8) { break 9; } elseif ($t29 === 9) { break 3; } else { break 2; }
} while (false);
$t30 = $l0 + 5; $t31 = $l3; if ($t30 < 0 || $t30 + 1 > $__astroPHP_N) __oob($t30);
$__astroPHP_M[$t30] = chr($t31 & 255);
$t32 = $l0 + 4; $t33 = $l7; if ($t32 < 0 || $t32 + 1 > $__astroPHP_N) __oob($t32);
$__astroPHP_M[$t32] = chr($t33 & 255);
$t34 = $l0; $t35 = (($l9 ^ 4294967295) + $l5) & 0xFFFFFFFF; if ($t34 < 0 || $t34 + 4 > $__astroPHP_N) __oob($t34);
$__astroPHP_M[$t34] = chr($t35 & 255); $__astroPHP_M[$t34 + 1] = chr(($t35 >> 8) & 255); $__astroPHP_M[$t34 + 2] = chr(($t35 >> 16) & 255); $__astroPHP_M[$t34 + 3] = chr(($t35 >> 24) & 255);
$__astroPHP_G0 = ($l2 + 32) & 0xFFFFFFFF;
return;
} while (false);
$t36 = ($l6 + 4294967181) & 0xFFFFFFFF;
if ($t36 === 0) { break 2; } elseif ($t36 === 1) { break 7; } elseif ($t36 === 2) { break 3; } elseif ($t36 === 3) { break 6; } elseif ($t36 === 4) { break 7; } elseif ($t36 === 5) { break 7; } elseif ($t36 === 6) { break 4; } else { break 7; }
} while (false);
$l4 = 4;
break 8;
} while (false);
$l4 = 8;
break 7;
} while (false);
$l4 = 16;
break 6;
} while (false);
$l4 = 32;
break 5;
} while (false);
$l4 = 64;
break 4;
} while (false);
$l4 = 128;
break 3;
} while (false);
f759(($l2 + 8) & 0xFFFFFFFF, $l1);
$t37 = $l2 + 8; if ($t37 < 0 || $t37 + 4 > $__astroPHP_N) __oob($t37);
$t38 = $l2 + 12; if ($t38 < 0 || $t38 + 4 > $__astroPHP_N) __oob($t38);
f2783($l2, unpack('V', $__astroPHP_M, $t37)[1], unpack('V', $__astroPHP_M, $t38)[1], 1);
$t39 = $l2; if ($t39 < 0 || $t39 + 4 > $__astroPHP_N) __oob($t39);
$t40 = $l2 + 4; if ($t40 < 0 || $t40 + 4 > $__astroPHP_N) __oob($t40);
$t41 = f1262($l6, unpack('V', $__astroPHP_M, $t39)[1], unpack('V', $__astroPHP_M, $t40)[1]);
$l4 = $t41;
break 3;
} while (false);
$l4 = 2;
} while (false);
do {
$t42 = $l4 & $l7;
if ($t42) { break 1; }
$l7 = $l4 | $l7;
continue 3;
} while (false);
f759(($l2 + 24) & 0xFFFFFFFF, $l1);
$t43 = $l2 + 24; if ($t43 < 0 || $t43 + 4 > $__astroPHP_N) __oob($t43);
$t44 = $l2 + 28; if ($t44 < 0 || $t44 + 4 > $__astroPHP_N) __oob($t44);
f2783(($l2 + 16) & 0xFFFFFFFF, unpack('V', $__astroPHP_M, $t43)[1], unpack('V', $__astroPHP_M, $t44)[1], 1);
$t45 = $l2 + 16; if ($t45 < 0 || $t45 + 4 > $__astroPHP_N) __oob($t45);
$t46 = $l2 + 20; if ($t46 < 0 || $t46 + 4 > $__astroPHP_N) __oob($t46);
$t47 = f1263($l6, unpack('V', $__astroPHP_M, $t45)[1], unpack('V', $__astroPHP_M, $t46)[1]);
$l4 = $t47;
} while (false);
f306($l8, $l4);
$l3 = 1;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f1261($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
$t0 = f447(1071639, 31);
$t1 = f2628($t0, $l0, $l1);
return $t1;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f1262($l0, $l1, $l2) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l3 = 0;
$l3 = ($__astroPHP_G0 - 32) & 0xFFFFFFFF;
$__astroPHP_G0 = $l3;
$t0 = $l3 + 8; $t1 = $l0; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$__astroPHP_M[$t0] = chr($t1 & 255); $__astroPHP_M[$t0 + 1] = chr(($t1 >> 8) & 255); $__astroPHP_M[$t0 + 2] = chr(($t1 >> 16) & 255); $__astroPHP_M[$t0 + 3] = chr(($t1 >> 24) & 255);
$t2 = $l3 + 28; $t3 = 20; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$__astroPHP_M[$t2] = chr($t3 & 255); $__astroPHP_M[$t2 + 1] = chr(($t3 >> 8) & 255); $__astroPHP_M[$t2 + 2] = chr(($t3 >> 16) & 255); $__astroPHP_M[$t2 + 3] = chr(($t3 >> 24) & 255);
$t4 = $l3 + 24; $t5 = ($l3 + 8) & 0xFFFFFFFF; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$__astroPHP_M[$t4] = chr($t5 & 255); $__astroPHP_M[$t4 + 1] = chr(($t5 >> 8) & 255); $__astroPHP_M[$t4 + 2] = chr(($t5 >> 16) & 255); $__astroPHP_M[$t4 + 3] = chr(($t5 >> 24) & 255);
f743(($l3 + 12) & 0xFFFFFFFF, 1058504, ($l3 + 24) & 0xFFFFFFFF);
$t6 = f2632(($l3 + 12) & 0xFFFFFFFF);
$t7 = f2628($t6, $l1, $l2);
$l0 = $t7;
$t8 = $l3 + 28; $t9 = 14; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$__astroPHP_M[$t8] = chr($t9 & 255); $__astroPHP_M[$t8 + 1] = chr(($t9 >> 8) & 255); $__astroPHP_M[$t8 + 2] = chr(($t9 >> 16) & 255); $__astroPHP_M[$t8 + 3] = chr(($t9 >> 24) & 255);
$t10 = $l3 + 24; $t11 = 1068684; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$__astroPHP_M[$t10] = chr($t11 & 255); $__astroPHP_M[$t10 + 1] = chr(($t11 >> 8) & 255); $__astroPHP_M[$t10 + 2] = chr(($t11 >> 16) & 255); $__astroPHP_M[$t10 + 3] = chr(($t11 >> 24) & 255);
f743(($l3 + 12) & 0xFFFFFFFF, 1059295, ($l3 + 24) & 0xFFFFFFFF);
$t12 = f2765($l0, ($l3 + 12) & 0xFFFFFFFF);
$l0 = $t12;
$__astroPHP_G0 = ($l3 + 32) & 0xFFFFFFFF;
return $l0;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f1263($l0, $l1, $l2) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l3 = 0;
$l3 = ($__astroPHP_G0 - 32) & 0xFFFFFFFF;
$__astroPHP_G0 = $l3;
$t0 = $l3 + 8; $t1 = $l0; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$__astroPHP_M[$t0] = chr($t1 & 255); $__astroPHP_M[$t0 + 1] = chr(($t1 >> 8) & 255); $__astroPHP_M[$t0 + 2] = chr(($t1 >> 16) & 255); $__astroPHP_M[$t0 + 3] = chr(($t1 >> 24) & 255);
$t2 = $l3 + 28; $t3 = 20; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$__astroPHP_M[$t2] = chr($t3 & 255); $__astroPHP_M[$t2 + 1] = chr(($t3 >> 8) & 255); $__astroPHP_M[$t2 + 2] = chr(($t3 >> 16) & 255); $__astroPHP_M[$t2 + 3] = chr(($t3 >> 24) & 255);
$t4 = $l3 + 24; $t5 = ($l3 + 8) & 0xFFFFFFFF; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$__astroPHP_M[$t4] = chr($t5 & 255); $__astroPHP_M[$t4 + 1] = chr(($t5 >> 8) & 255); $__astroPHP_M[$t4 + 2] = chr(($t5 >> 16) & 255); $__astroPHP_M[$t4 + 3] = chr(($t5 >> 24) & 255);
f743(($l3 + 12) & 0xFFFFFFFF, 1058446, ($l3 + 24) & 0xFFFFFFFF);
$t6 = f2632(($l3 + 12) & 0xFFFFFFFF);
$t7 = f2628($t6, $l1, $l2);
$t8 = f2633($t7, 1070687, 31);
$l0 = $t8;
$__astroPHP_G0 = ($l3 + 32) & 0xFFFFFFFF;
return $l0;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f1264($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l2 = ($__astroPHP_G0 - 16) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
$t0 = $l1 + 4; if ($t0 < 0 || $t0 + 8 > $__astroPHP_N) __oob($t0);
$t1 = $l2 + 8; $t2 = __rotl64((unpack('P', $__astroPHP_M, $t0)[1]), 32); if ($t1 < 0 || $t1 + 8 > $__astroPHP_N) __oob($t1);
__st64($__astroPHP_M, $t1, $t2);
$l3 = 4294967295;
do {
$t3 = f748(($l2 + 8) & 0xFFFFFFFF);
$l4 = $t3;
$t4 = ($l4 === 4294967295);
if ($t4) { break 1; }
do {
$t5 = f748(($l2 + 8) & 0xFFFFFFFF);
$l5 = $t5;
$t6 = ($l5 === 4294967295);
if ($t6) { break 1; }
$t7 = $l2 + 8; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$t8 = $l1 + 8; $t9 = unpack('V', $__astroPHP_M, $t7)[1]; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$__astroPHP_M[$t8] = chr($t9 & 255); $__astroPHP_M[$t8 + 1] = chr(($t9 >> 8) & 255); $__astroPHP_M[$t8 + 2] = chr(($t9 >> 16) & 255); $__astroPHP_M[$t8 + 3] = chr(($t9 >> 24) & 255);
$t10 = $l0 + 4; $t11 = $l5; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$__astroPHP_M[$t10] = chr($t11 & 255); $__astroPHP_M[$t10 + 1] = chr(($t11 >> 8) & 255); $__astroPHP_M[$t10 + 2] = chr(($t11 >> 16) & 255); $__astroPHP_M[$t10 + 3] = chr(($t11 >> 24) & 255);
$l3 = $l4;
} while (false);
$t12 = $l0; $t13 = $l3; if ($t12 < 0 || $t12 + 4 > $__astroPHP_N) __oob($t12);
$__astroPHP_M[$t12] = chr($t13 & 255); $__astroPHP_M[$t12 + 1] = chr(($t13 >> 8) & 255); $__astroPHP_M[$t12 + 2] = chr(($t13 >> 16) & 255); $__astroPHP_M[$t12 + 3] = chr(($t13 >> 24) & 255);
$__astroPHP_G0 = ($l2 + 16) & 0xFFFFFFFF;
return;
} while (false);
f2988(1066988);
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f1265($l0) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l1 = 0;
$l2 = 0;
$l1 = ($__astroPHP_G0 - 16) & 0xFFFFFFFF;
$__astroPHP_G0 = $l1;
$t0 = $l0 + 4; if ($t0 < 0 || $t0 + 8 > $__astroPHP_N) __oob($t0);
$t1 = $l1 + 8; $t2 = __rotl64((unpack('P', $__astroPHP_M, $t0)[1]), 32); if ($t1 < 0 || $t1 + 8 > $__astroPHP_N) __oob($t1);
__st64($__astroPHP_M, $t1, $t2);
do {
$t3 = f748(($l1 + 8) & 0xFFFFFFFF);
$l2 = $t3;
$t4 = ($l2 !== 4294967295);
if ($t4) { break 1; }
f2988(1066956);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t5 = $l1 + 8; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$t6 = $l0 + 8; $t7 = unpack('V', $__astroPHP_M, $t5)[1]; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$__astroPHP_M[$t6] = chr($t7 & 255); $__astroPHP_M[$t6 + 1] = chr(($t7 >> 8) & 255); $__astroPHP_M[$t6 + 2] = chr(($t7 >> 16) & 255); $__astroPHP_M[$t6 + 3] = chr(($t7 >> 24) & 255);
$__astroPHP_G0 = ($l1 + 16) & 0xFFFFFFFF;
return $l2;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f1266($l0) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l1 = 0;
$l1 = ($__astroPHP_G0 - 16) & 0xFFFFFFFF;
$__astroPHP_G0 = $l1;
$t0 = $l0 + 4; if ($t0 < 0 || $t0 + 8 > $__astroPHP_N) __oob($t0);
$t1 = $l1 + 8; $t2 = __rotl64((unpack('P', $__astroPHP_M, $t0)[1]), 32); if ($t1 < 0 || $t1 + 8 > $__astroPHP_N) __oob($t1);
__st64($__astroPHP_M, $t1, $t2);
do {
$t3 = f748(($l1 + 8) & 0xFFFFFFFF);
$l0 = $t3;
$t4 = ($l0 !== 4294967295);
if ($t4) { break 1; }
f2988(1066972);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__astroPHP_G0 = ($l1 + 16) & 0xFFFFFFFF;
return $l0;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f1267($l0, $l1, $l2, $l3, $l4) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l5 = ($__astroPHP_G0 - 32) & 0xFFFFFFFF;
$__astroPHP_G0 = $l5;
$t0 = $l5 + 16; $t1 = $l2; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$__astroPHP_M[$t0] = chr($t1 & 255); $__astroPHP_M[$t0 + 1] = chr(($t1 >> 8) & 255); $__astroPHP_M[$t0 + 2] = chr(($t1 >> 16) & 255); $__astroPHP_M[$t0 + 3] = chr(($t1 >> 24) & 255);
$l6 = ($l1 + 16) & 0xFFFFFFFF;
$t2 = f2621($l6, ($l5 + 16) & 0xFFFFFFFF);
$l11 = $t2;
$t3 = $l5 + 20; $t4 = ($l5 + 16) & 0xFFFFFFFF; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$__astroPHP_M[$t3] = chr($t4 & 255); $__astroPHP_M[$t3 + 1] = chr(($t4 >> 8) & 255); $__astroPHP_M[$t3 + 2] = chr(($t4 >> 16) & 255); $__astroPHP_M[$t3 + 3] = chr(($t4 >> 24) & 255);
f469($l1, 1, $l6);
$t5 = $l5 + 28; $t6 = $l1; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$__astroPHP_M[$t5] = chr($t6 & 255); $__astroPHP_M[$t5 + 1] = chr(($t6 >> 8) & 255); $__astroPHP_M[$t5 + 2] = chr(($t6 >> 16) & 255); $__astroPHP_M[$t5 + 3] = chr(($t6 >> 24) & 255);
$t7 = $l5 + 24; $t8 = ($l5 + 20) & 0xFFFFFFFF; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$__astroPHP_M[$t7] = chr($t8 & 255); $__astroPHP_M[$t7 + 1] = chr(($t8 >> 8) & 255); $__astroPHP_M[$t7 + 2] = chr(($t8 >> 16) & 255); $__astroPHP_M[$t7 + 3] = chr(($t8 >> 24) & 255);
f1325(($l5 + 8) & 0xFFFFFFFF, $l1, $l11, ($l5 + 24) & 0xFFFFFFFF, 1064164);
$t9 = $l1; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$l6 = unpack('V', $__astroPHP_M, $t9)[1];
$t10 = $l5 + 12; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$l7 = unpack('V', $__astroPHP_M, $t10)[1];
do {
do {
$t11 = $l5 + 8; if ($t11 < 0 || $t11 + 4 > $__astroPHP_N) __oob($t11);
$t12 = ((unpack('V', $__astroPHP_M, $t11)[1]) !== 1);
if ($t12) { break 1; }
$l8 = ($l6 + $l7) & 0xFFFFFFFF;
$t13 = $l8; if ($t13 < 0 || $t13 + 1 > $__astroPHP_N) __oob($t13);
$l9 = ord($__astroPHP_M[$t13]);
$l10 = (($l11 & 0xFFFFFFFF)) >> (25 & 31);
$t14 = $l8; $t15 = $l10; if ($t14 < 0 || $t14 + 1 > $__astroPHP_N) __oob($t14);
$__astroPHP_M[$t14] = chr($t15 & 255);
$t16 = $l1 + 4; if ($t16 < 0 || $t16 + 4 > $__astroPHP_N) __oob($t16);
$t17 = (((($l6 + ((unpack('V', $__astroPHP_M, $t16)[1]) & (($l7 + 4294967288) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF); $t18 = $l10; if ($t17 < 0 || $t17 + 1 > $__astroPHP_N) __oob($t17);
$__astroPHP_M[$t17] = chr($t18 & 255);
$t19 = $l1 + 12; if ($t19 < 0 || $t19 + 4 > $__astroPHP_N) __oob($t19);
$t20 = $l1 + 12; $t21 = ((unpack('V', $__astroPHP_M, $t19)[1]) + 1) & 0xFFFFFFFF; if ($t20 < 0 || $t20 + 4 > $__astroPHP_N) __oob($t20);
$__astroPHP_M[$t20] = chr($t21 & 255); $__astroPHP_M[$t20 + 1] = chr(($t21 >> 8) & 255); $__astroPHP_M[$t20 + 2] = chr(($t21 >> 16) & 255); $__astroPHP_M[$t20 + 3] = chr(($t21 >> 24) & 255);
$t22 = $l1 + 8; if ($t22 < 0 || $t22 + 4 > $__astroPHP_N) __oob($t22);
$t23 = $l1 + 8; $t24 = ((unpack('V', $__astroPHP_M, $t22)[1]) - ($l9 & 1)) & 0xFFFFFFFF; if ($t23 < 0 || $t23 + 4 > $__astroPHP_N) __oob($t23);
$__astroPHP_M[$t23] = chr($t24 & 255); $__astroPHP_M[$t23 + 1] = chr(($t24 >> 8) & 255); $__astroPHP_M[$t23 + 2] = chr(($t24 >> 16) & 255); $__astroPHP_M[$t23 + 3] = chr(($t24 >> 24) & 255);
$l1 = 0;
$l6 = ($l6 + (__mul32(((0 - $l7) & 0xFFFFFFFF), 12))) & 0xFFFFFFFF;
$t25 = (($l6 + 4294967292) & 0xFFFFFFFF); $t26 = $l4; if ($t25 < 0 || $t25 + 4 > $__astroPHP_N) __oob($t25);
$__astroPHP_M[$t25] = chr($t26 & 255); $__astroPHP_M[$t25 + 1] = chr(($t26 >> 8) & 255); $__astroPHP_M[$t25 + 2] = chr(($t26 >> 16) & 255); $__astroPHP_M[$t25 + 3] = chr(($t26 >> 24) & 255);
$t27 = (($l6 + 4294967288) & 0xFFFFFFFF); $t28 = $l3; if ($t27 < 0 || $t27 + 4 > $__astroPHP_N) __oob($t27);
$__astroPHP_M[$t27] = chr($t28 & 255); $__astroPHP_M[$t27 + 1] = chr(($t28 >> 8) & 255); $__astroPHP_M[$t27 + 2] = chr(($t28 >> 16) & 255); $__astroPHP_M[$t27 + 3] = chr(($t28 >> 24) & 255);
$t29 = (($l6 + 4294967284) & 0xFFFFFFFF); $t30 = $l2; if ($t29 < 0 || $t29 + 4 > $__astroPHP_N) __oob($t29);
$__astroPHP_M[$t29] = chr($t30 & 255); $__astroPHP_M[$t29 + 1] = chr(($t30 >> 8) & 255); $__astroPHP_M[$t29 + 2] = chr(($t30 >> 16) & 255); $__astroPHP_M[$t29 + 3] = chr(($t30 >> 24) & 255);
break 2;
} while (false);
$l1 = ($l6 + (__mul32(((0 - $l7) & 0xFFFFFFFF), 12))) & 0xFFFFFFFF;
$l7 = ($l1 + 4294967292) & 0xFFFFFFFF;
$t31 = $l7; if ($t31 < 0 || $t31 + 4 > $__astroPHP_N) __oob($t31);
$l6 = unpack('V', $__astroPHP_M, $t31)[1];
$t32 = $l7; $t33 = $l4; if ($t32 < 0 || $t32 + 4 > $__astroPHP_N) __oob($t32);
$__astroPHP_M[$t32] = chr($t33 & 255); $__astroPHP_M[$t32 + 1] = chr(($t33 >> 8) & 255); $__astroPHP_M[$t32 + 2] = chr(($t33 >> 16) & 255); $__astroPHP_M[$t32 + 3] = chr(($t33 >> 24) & 255);
$l7 = ($l1 + 4294967288) & 0xFFFFFFFF;
$t34 = $l7; if ($t34 < 0 || $t34 + 4 > $__astroPHP_N) __oob($t34);
$l1 = unpack('V', $__astroPHP_M, $t34)[1];
$t35 = $l7; $t36 = $l3; if ($t35 < 0 || $t35 + 4 > $__astroPHP_N) __oob($t35);
$__astroPHP_M[$t35] = chr($t36 & 255); $__astroPHP_M[$t35 + 1] = chr(($t36 >> 8) & 255); $__astroPHP_M[$t35 + 2] = chr(($t36 >> 16) & 255); $__astroPHP_M[$t35 + 3] = chr(($t36 >> 24) & 255);
} while (false);
$t37 = $l0 + 4; $t38 = $l6; if ($t37 < 0 || $t37 + 4 > $__astroPHP_N) __oob($t37);
$__astroPHP_M[$t37] = chr($t38 & 255); $__astroPHP_M[$t37 + 1] = chr(($t38 >> 8) & 255); $__astroPHP_M[$t37 + 2] = chr(($t38 >> 16) & 255); $__astroPHP_M[$t37 + 3] = chr(($t38 >> 24) & 255);
$t39 = $l0; $t40 = $l1; if ($t39 < 0 || $t39 + 4 > $__astroPHP_N) __oob($t39);
$__astroPHP_M[$t39] = chr($t40 & 255); $__astroPHP_M[$t39 + 1] = chr(($t40 >> 8) & 255); $__astroPHP_M[$t39 + 2] = chr(($t40 >> 16) & 255); $__astroPHP_M[$t39 + 3] = chr(($t40 >> 24) & 255);
$__astroPHP_G0 = ($l5 + 32) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f1268($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
$t0 = f447(1076411, 30);
$t1 = f2628($t0, $l0, $l1);
return $t1;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f1269($l0, $l1, $l2, $l3, $l4, $l5) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l6 = 0;
$l6 = ($__astroPHP_G0 - 16) & 0xFFFFFFFF;
$__astroPHP_G0 = $l6;
$t0 = $l6 + 15; $t1 = 0; if ($t0 < 0 || $t0 + 1 > $__astroPHP_N) __oob($t0);
$__astroPHP_M[$t0] = chr($t1 & 255);
$t2 = $l6 + 13; $t3 = 1; if ($t2 < 0 || $t2 + 2 > $__astroPHP_N) __oob($t2);
$__astroPHP_M[$t2] = chr($t3 & 255); $__astroPHP_M[$t2 + 1] = chr(($t3 >> 8) & 255);
$t4 = $l6 + 12; $t5 = $l3; if ($t4 < 0 || $t4 + 1 > $__astroPHP_N) __oob($t4);
$__astroPHP_M[$t4] = chr($t5 & 255);
$t6 = $l6 + 8; $t7 = 0; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$__astroPHP_M[$t6] = chr($t7 & 255); $__astroPHP_M[$t6 + 1] = chr(($t7 >> 8) & 255); $__astroPHP_M[$t6 + 2] = chr(($t7 >> 16) & 255); $__astroPHP_M[$t6 + 3] = chr(($t7 >> 24) & 255);
$t8 = $l6 + 4; $t9 = $l2; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$__astroPHP_M[$t8] = chr($t9 & 255); $__astroPHP_M[$t8 + 1] = chr(($t9 >> 8) & 255); $__astroPHP_M[$t8 + 2] = chr(($t9 >> 16) & 255); $__astroPHP_M[$t8 + 3] = chr(($t9 >> 24) & 255);
$t10 = $l6; $t11 = $l1; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$__astroPHP_M[$t10] = chr($t11 & 255); $__astroPHP_M[$t10 + 1] = chr(($t11 >> 8) & 255); $__astroPHP_M[$t10 + 2] = chr(($t11 >> 16) & 255); $__astroPHP_M[$t10 + 3] = chr(($t11 >> 24) & 255);
f1402($l0, $l6, $l4, $l5);
$__astroPHP_G0 = ($l6 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f1270($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l2 = ($__astroPHP_G0 - 80) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
$l3 = ($l0 + 80) & 0xFFFFFFFF;
do {
$t0 = $l0 + 136; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$t1 = ((unpack('V', $__astroPHP_M, $t0)[1]) !== 2);
if ($t1) { break 1; }
f430(($l2 + 8) & 0xFFFFFFFF);
__copy($__astroPHP_M, $l3, ($l2 + 8) & 0xFFFFFFFF, 72);
} while (false);
$t2 = $l0 + 52; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$l4 = unpack('V', $__astroPHP_M, $t2)[1];
f1271($l2, $l3, $l1, ($l4 - $l1) & 0xFFFFFFFF);
do {
do {
$t3 = $l2; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$t4 = ((unpack('V', $__astroPHP_M, $t3)[1]) !== 1);
if ($t4) { break 1; }
$l3 = 2;
$t5 = $l2 + 4; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$l1 = ((($l1 + (unpack('V', $__astroPHP_M, $t5)[1])) & 0xFFFFFFFF) + 2) & 0xFFFFFFFF;
$t6 = $l0 + 56; $t7 = $l1; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$__astroPHP_M[$t6] = chr($t7 & 255); $__astroPHP_M[$t6 + 1] = chr(($t7 >> 8) & 255); $__astroPHP_M[$t6 + 2] = chr(($t7 >> 16) & 255); $__astroPHP_M[$t6 + 3] = chr(($t7 >> 24) & 255);
$t8 = $l0 + 64; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$t9 = $l0 + 48; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$t10 = ($l0 + 176) & 0xFFFFFFFF;
$l0 = unpack('V', $__astroPHP_M, $t9)[1];
f1269($t10, unpack('V', $__astroPHP_M, $t8)[1], ($l1 - $l0) & 0xFFFFFFFF, 2, $l0, ($l4 - $l0) & 0xFFFFFFFF);
break 2;
} while (false);
$t11 = $l0 + 56; $t12 = $l4; if ($t11 < 0 || $t11 + 4 > $__astroPHP_N) __oob($t11);
$__astroPHP_M[$t11] = chr($t12 & 255); $__astroPHP_M[$t11 + 1] = chr(($t12 >> 8) & 255); $__astroPHP_M[$t11 + 2] = chr(($t12 >> 16) & 255); $__astroPHP_M[$t11 + 3] = chr(($t12 >> 24) & 255);
$t13 = $l0 + 64; if ($t13 < 0 || $t13 + 4 > $__astroPHP_N) __oob($t13);
$t14 = $l0 + 48; if ($t14 < 0 || $t14 + 4 > $__astroPHP_N) __oob($t14);
$t15 = f1268(unpack('V', $__astroPHP_M, $t13)[1], ($l4 - (unpack('V', $__astroPHP_M, $t14)[1])) & 0xFFFFFFFF);
f306(($l0 + 152) & 0xFFFFFFFF, $t15);
$l3 = 0;
} while (false);
$__astroPHP_G0 = ($l2 + 80) & 0xFFFFFFFF;
return $l3;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f1271($l0, $l1, $l2, $l3) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l4 = 0;
$l5 = 0;
$l4 = ($__astroPHP_G0 - 16) & 0xFFFFFFFF;
$__astroPHP_G0 = $l4;
$t0 = $l4 + 8; $t1 = 1; if ($t0 < 0 || $t0 + 8 > $__astroPHP_N) __oob($t0);
__st64($__astroPHP_M, $t0, $t1);
do {
do {
$t2 = $l1 + 64; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$l5 = unpack('V', $__astroPHP_M, $t2)[1];
$t3 = ($l3 >= $l5);
if ($t3) { break 1; }
$l1 = 0;
break 2;
} while (false);
$t4 = $l1 + 60; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$t5 = $l1 + 48; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
(__indirect(unpack('V', $__astroPHP_M, $t5)[1], 'I32,I32,I32,I32,I32,I32,I32->'))($l4, $l1, ($l4 + 8) & 0xFFFFFFFF, $l2, $l3, unpack('V', $__astroPHP_M, $t4)[1], $l5);
$t6 = $l4 + 4; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$l3 = unpack('V', $__astroPHP_M, $t6)[1];
$t7 = $l4; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$l1 = unpack('V', $__astroPHP_M, $t7)[1];
} while (false);
$t8 = $l0 + 4; $t9 = $l3; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$__astroPHP_M[$t8] = chr($t9 & 255); $__astroPHP_M[$t8 + 1] = chr(($t9 >> 8) & 255); $__astroPHP_M[$t8 + 2] = chr(($t9 >> 16) & 255); $__astroPHP_M[$t8 + 3] = chr(($t9 >> 24) & 255);
$t10 = $l0; $t11 = $l1; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$__astroPHP_M[$t10] = chr($t11 & 255); $__astroPHP_M[$t10 + 1] = chr(($t11 >> 8) & 255); $__astroPHP_M[$t10 + 2] = chr(($t11 >> 16) & 255); $__astroPHP_M[$t10 + 3] = chr(($t11 >> 24) & 255);
$__astroPHP_G0 = ($l4 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f1272($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l2 = 0;
$l3 = 0;
$t0 = f514($l0);
do {
do {
do {
$t1 = $l0 + 56; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$l2 = unpack('V', $__astroPHP_M, $t1)[1];
$t2 = $l0 + 52; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$t3 = ($l2 === (unpack('V', $__astroPHP_M, $t2)[1]));
if ($t3) { break 1; }
$t4 = $l2; if ($t4 < 0 || $t4 + 1 > $__astroPHP_N) __oob($t4);
$t5 = f1259($l1, ord($__astroPHP_M[$t4]));
$t6 = $t5;
if ($t6) { break 2; }
} while (false);
f760($l0);
$t7 = $l0 + 52; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$t8 = $l0 + 56; $t9 = unpack('V', $__astroPHP_M, $t7)[1]; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$__astroPHP_M[$t8] = chr($t9 & 255); $__astroPHP_M[$t8 + 1] = chr(($t9 >> 8) & 255); $__astroPHP_M[$t8 + 2] = chr(($t9 >> 16) & 255); $__astroPHP_M[$t8 + 3] = chr(($t9 >> 24) & 255);
break 2;
} while (false);
$t10 = f514($l0);
$l3 = ($l0 + 76) & 0xFFFFFFFF;
do {
while (true) {
\AstroPHP\Internal\Budget::tick();
$t11 = $l0 + 56; if ($t11 < 0 || $t11 + 4 > $__astroPHP_N) __oob($t11);
$l2 = unpack('V', $__astroPHP_M, $t11)[1];
$t12 = $l0 + 52; if ($t12 < 0 || $t12 + 4 > $__astroPHP_N) __oob($t12);
$t13 = ($l2 === (unpack('V', $__astroPHP_M, $t12)[1]));
if ($t13) { break 2; }
do {
do {
do {
$t14 = $l2; if ($t14 < 0 || $t14 + 1 > $__astroPHP_N) __oob($t14);
$l2 = ord($__astroPHP_M[$t14]);
$t15 = ($l2 !== 95);
if ($t15) { break 1; }
$t16 = f514($l0);
$t17 = $l3; $t18 = 1; if ($t17 < 0 || $t17 + 1 > $__astroPHP_N) __oob($t17);
$__astroPHP_M[$t17] = chr($t18 & 255);
do {
$t19 = $l0 + 56; if ($t19 < 0 || $t19 + 4 > $__astroPHP_N) __oob($t19);
$l2 = unpack('V', $__astroPHP_M, $t19)[1];
$t20 = $l0 + 52; if ($t20 < 0 || $t20 + 4 > $__astroPHP_N) __oob($t20);
$t21 = ($l2 === (unpack('V', $__astroPHP_M, $t20)[1]));
if ($t21) { break 1; }
$t22 = $l2; if ($t22 < 0 || $t22 + 1 > $__astroPHP_N) __oob($t22);
$t23 = f1259($l1, ord($__astroPHP_M[$t22]));
$t24 = $t23;
if ($t24) { break 3; }
} while (false);
f760($l0);
$t25 = $l0 + 52; if ($t25 < 0 || $t25 + 4 > $__astroPHP_N) __oob($t25);
$t26 = $l0 + 56; $t27 = unpack('V', $__astroPHP_M, $t25)[1]; if ($t26 < 0 || $t26 + 4 > $__astroPHP_N) __oob($t26);
$__astroPHP_M[$t26] = chr($t27 & 255); $__astroPHP_M[$t26 + 1] = chr(($t27 >> 8) & 255); $__astroPHP_M[$t26 + 2] = chr(($t27 >> 16) & 255); $__astroPHP_M[$t26 + 3] = chr(($t27 >> 24) & 255);
break 6;
} while (false);
$t28 = f1259($l1, $l2);
$t29 = ($t28 === 0);
if ($t29) { break 2; }
} while (false);
$t30 = f514($l0);
continue 2;
} while (false);
break;
}
$t31 = $l0 + 56; if ($t31 < 0 || $t31 + 4 > $__astroPHP_N) __oob($t31);
$l2 = unpack('V', $__astroPHP_M, $t31)[1];
$t32 = $l0 + 52; if ($t32 < 0 || $t32 + 4 > $__astroPHP_N) __oob($t32);
$t33 = ($l2 === (unpack('V', $__astroPHP_M, $t32)[1]));
if ($t33) { break 1; }
$t34 = $l2; if ($t34 < 0 || $t34 + 1 > $__astroPHP_N) __oob($t34);
$t35 = ((ord($__astroPHP_M[$t34])) !== 110);
if ($t35) { break 1; }
$t36 = $l0 + 56; $t37 = ($l2 + 1) & 0xFFFFFFFF; if ($t36 < 0 || $t36 + 4 > $__astroPHP_N) __oob($t36);
$__astroPHP_M[$t36] = chr($t37 & 255); $__astroPHP_M[$t36 + 1] = chr(($t37 >> 8) & 255); $__astroPHP_M[$t36 + 2] = chr(($t37 >> 16) & 255); $__astroPHP_M[$t36 + 3] = chr(($t37 >> 24) & 255);
$l1 = ($l1 + 6) & 0xFFFFFFFF;
} while (false);
$t38 = f1273($l0, $l1);
$s0 = $t38;
return $s0;
} while (false);
return 0;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f1273($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l2 = 0;
$l3 = 0;
do {
$t0 = $l0 + 56; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l2 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = $l0 + 52; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$t2 = ($l2 === (unpack('V', $__astroPHP_M, $t1)[1]));
if ($t2) { break 1; }
do {
do {
do {
$t3 = $l2; if ($t3 < 0 || $t3 + 1 > $__astroPHP_N) __oob($t3);
$l3 = __s8_32(ord($__astroPHP_M[$t3]));
$t4 = (__s32($l3) > __s32(4294967295));
if ($t4) { break 1; }
$t5 = f529(($l0 + 48) & 0xFFFFFFFF);
$l3 = $t5;
$t6 = ($l3 === 4294967295);
if ($t6) { break 3; }
$t7 = f1281($l3);
$t8 = $t7;
if ($t8) { break 2; }
break 4;
} while (false);
$t9 = f1282($l3);
$t10 = ($t9 === 0);
if ($t10) { break 3; }
} while (false);
$l3 = ($l0 + 48) & 0xFFFFFFFF;
$t11 = $l0 + 48; if ($t11 < 0 || $t11 + 4 > $__astroPHP_N) __oob($t11);
$l2 = ($l2 - (unpack('V', $__astroPHP_M, $t11)[1])) & 0xFFFFFFFF;
do {
while (true) {
\AstroPHP\Internal\Budget::tick();
$t12 = f514($l0);
$t13 = f529($l3);
$l1 = $t13;
$t14 = ($l1 === 4294967295);
if ($t14) { break 2; }
$t15 = f1281($l1);
$t16 = $t15;
if ($t16) { continue 1; }
break;
}
} while (false);
$t17 = $l0 + 56; if ($t17 < 0 || $t17 + 4 > $__astroPHP_N) __oob($t17);
$t18 = $l0 + 48; if ($t18 < 0 || $t18 + 4 > $__astroPHP_N) __oob($t18);
$t19 = f1283($l2, ((unpack('V', $__astroPHP_M, $t17)[1]) - (unpack('V', $__astroPHP_M, $t18)[1])) & 0xFFFFFFFF);
f306(($l0 + 152) & 0xFFFFFFFF, $t19);
$t20 = $l0 + 52; if ($t20 < 0 || $t20 + 4 > $__astroPHP_N) __oob($t20);
$t21 = $l0 + 56; $t22 = unpack('V', $__astroPHP_M, $t20)[1]; if ($t21 < 0 || $t21 + 4 > $__astroPHP_N) __oob($t21);
$__astroPHP_M[$t21] = chr($t22 & 255); $__astroPHP_M[$t21 + 1] = chr(($t22 >> 8) & 255); $__astroPHP_M[$t21 + 2] = chr(($t22 >> 16) & 255); $__astroPHP_M[$t21 + 3] = chr(($t22 >> 24) & 255);
$s0 = 0;
return $s0;
} while (false);
f2988(1067220);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
return $l1;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f1274($l0) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l1 = 0;
$l2 = 0;
$l1 = 255;
do {
$t0 = $l0 + 56; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l2 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = $l0 + 52; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$t2 = ($l2 === (unpack('V', $__astroPHP_M, $t1)[1]));
if ($t2) { break 1; }
$t3 = $l2; if ($t3 < 0 || $t3 + 1 > $__astroPHP_N) __oob($t3);
$t4 = (((ord($__astroPHP_M[$t3])) | 32) !== 101);
if ($t4) { break 1; }
$t5 = f514($l0);
$t6 = f1275($l0);
$l1 = $t6;
} while (false);
return $l1;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f1275($l0) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l1 = 154;
do {
$t0 = $l0 + 56; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l2 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = $l0 + 52; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$t2 = ($l2 === (unpack('V', $__astroPHP_M, $t1)[1]));
if ($t2) { break 1; }
$l3 = 155;
do {
do {
$t3 = $l2; if ($t3 < 0 || $t3 + 1 > $__astroPHP_N) __oob($t3);
$t4 = ((ord($__astroPHP_M[$t3])) + 4294967253) & 0xFFFFFFFF;
if ($t4 === 0) { break 1; } elseif ($t4 === 1) { break 3; } elseif ($t4 === 2) { break 2; } else { break 3; }
} while (false);
$l3 = 154;
} while (false);
$t5 = f514($l0);
$l1 = $l3;
} while (false);
f1278($l0);
return $l1;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f1276($l0) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l1 = 152;
$l2 = 152;
do {
while (true) {
\AstroPHP\Internal\Budget::tick();
$t0 = $l0 + 56; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l3 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = $l0 + 52; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$t2 = ($l3 === (unpack('V', $__astroPHP_M, $t1)[1]));
if ($t2) { break 2; }
do {
do {
do {
$t3 = $l3; if ($t3 < 0 || $t3 + 1 > $__astroPHP_N) __oob($t3);
$l4 = ord($__astroPHP_M[$t3]);
$t4 = (($l4 & 248) !== 48);
if ($t4) { break 1; }
$l3 = $l1;
$l5 = $l2;
break 2;
} while (false);
$l3 = 149;
$l5 = 149;
$t5 = (($l4 & 254) !== 56);
if ($t5) { break 2; }
} while (false);
$t6 = f514($l0);
$l1 = $l3;
$l2 = $l5;
continue 2;
} while (false);
break;
}
do {
do {
$t7 = ($l4 === 46);
if ($t7) { break 1; }
$t8 = ($l4 === 101);
if ($t8) { break 2; }
break 3;
} while (false);
$t9 = (($l1 & 255) !== 149);
if ($t9) { break 2; }
$t10 = f514($l0);
$t11 = f1277($l0);
$s0 = $t11;
return $s0;
} while (false);
$t12 = (($l1 & 255) !== 149);
if ($t12) { break 1; }
$t13 = f514($l0);
$t14 = f1275($l0);
$s0 = $t14;
return $s0;
} while (false);
$t15 = f1273($l0, $l2);
return $t15;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f1277($l0) {
\AstroPHP\Internal\Budget::enter();
try {
f1280($l0);
$t0 = f1274($l0);
$t1 = f1273($l0, 150);
return $t1;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f1278($l0) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l1 = 0;
do {
do {
$t0 = $l0 + 56; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l1 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = $l0 + 52; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$t2 = ($l1 === (unpack('V', $__astroPHP_M, $t1)[1]));
if ($t2) { break 1; }
$t3 = $l1; if ($t3 < 0 || $t3 + 1 > $__astroPHP_N) __oob($t3);
$t4 = (((((ord($__astroPHP_M[$t3])) + 4294967248) & 0xFFFFFFFF) & 255) < 10);
if ($t4) { break 2; }
} while (false);
f760($l0);
return;
} while (false);
$t5 = f514($l0);
f1279($l0);
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f1279($l0) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l1 = 0;
$l2 = 0;
$l1 = ($l0 + 76) & 0xFFFFFFFF;
do {
while (true) {
\AstroPHP\Internal\Budget::tick();
$t0 = $l0 + 56; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l2 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = $l0 + 52; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$t2 = ($l2 === (unpack('V', $__astroPHP_M, $t1)[1]));
if ($t2) { break 2; }
do {
do {
$t3 = $l2; if ($t3 < 0 || $t3 + 1 > $__astroPHP_N) __oob($t3);
$l2 = ord($__astroPHP_M[$t3]);
$t4 = ($l2 !== 95);
if ($t4) { break 1; }
$t5 = f514($l0);
$t6 = $l1; $t7 = 1; if ($t6 < 0 || $t6 + 1 > $__astroPHP_N) __oob($t6);
$__astroPHP_M[$t6] = chr($t7 & 255);
do {
$t8 = $l0 + 56; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$l2 = unpack('V', $__astroPHP_M, $t8)[1];
$t9 = $l0 + 52; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$t10 = ($l2 === (unpack('V', $__astroPHP_M, $t9)[1]));
if ($t10) { break 1; }
$t11 = $l2; if ($t11 < 0 || $t11 + 1 > $__astroPHP_N) __oob($t11);
$t12 = (((((ord($__astroPHP_M[$t11])) + 4294967248) & 0xFFFFFFFF) & 255) < 10);
if ($t12) { break 3; }
} while (false);
f760($l0);
break 4;
} while (false);
$t13 = (((($l2 + 4294967248) & 0xFFFFFFFF) & 255) >= 10);
if ($t13) { break 3; }
} while (false);
$t14 = f514($l0);
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f1280($l0) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l1 = 0;
do {
$t0 = $l0 + 56; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l1 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = $l0 + 52; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$t2 = ($l1 === (unpack('V', $__astroPHP_M, $t1)[1]));
if ($t2) { break 1; }
$t3 = $l1; if ($t3 < 0 || $t3 + 1 > $__astroPHP_N) __oob($t3);
$t4 = (((((ord($__astroPHP_M[$t3])) + 4294967248) & 0xFFFFFFFF) & 255) > 9);
if ($t4) { break 1; }
$t5 = f514($l0);
f1279($l0);
} while (false);
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f1281($l0) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
do {
do {
$t0 = ($l0 < 128);
if ($t0) { break 1; }
$t1 = f1247($l0);
$l0 = $t1;
break 2;
} while (false);
$t2 = $l0 + 1114880; if ($t2 < 0 || $t2 + 1 > $__astroPHP_N) __oob($t2);
$l0 = ord($__astroPHP_M[$t2]);
} while (false);
return $l0 & 1;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f1282($l0) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
do {
$t0 = ($l0 > 127);
if ($t0) { break 1; }
$t1 = $l0 + 1114880; if ($t1 < 0 || $t1 + 1 > $__astroPHP_N) __oob($t1);
$s0 = ((ord($__astroPHP_M[$t1])) & 2) >> (1 & 31);
return $s0;
} while (false);
f2967($l0, 128, 1068556);
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f1283($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
$t0 = f447(1070481, 31);
$t1 = f2628($t0, $l0, $l1);
return $t1;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f1284($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l2 = ($__astroPHP_G0 - 16) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
f1285(($l2 + 8) & 0xFFFFFFFF, $l1);
$l3 = 4294967295;
do {
do {
$t0 = $l2 + 8; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$t1 = (((unpack('V', $__astroPHP_M, $t0)[1]) & 1) === 0);
if ($t1) { break 1; }
$t2 = $l2 + 12; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$l4 = unpack('V', $__astroPHP_M, $t2)[1];
do {
while (true) {
\AstroPHP\Internal\Budget::tick();
f1285($l2, $l1);
$t3 = $l2; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$t4 = ((unpack('V', $__astroPHP_M, $t3)[1]) !== 1);
if ($t4) { break 2; }
$t5 = $l2 + 4; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$l4 = (unpack('V', $__astroPHP_M, $t5)[1]) | (($l4 << (4 & 31)) & 0xFFFFFFFF);
$t6 = ($l4 > 1114111);
if ($t6) { break 3; }
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l1 = ((((($l4 ^ 55296) + 4293853184) & 0xFFFFFFFF) < 4293855232)) ? 4294967295 : $l4;
$t7 = $l1;
$l1 = (int)(($l1 === 4294967295));
$l4 = ($l1) ? $l4 : $t7;
$l3 = ($l1) ? 2 : 0;
break 2;
} while (false);
} while (false);
$t8 = $l0 + 4; $t9 = $l4; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$__astroPHP_M[$t8] = chr($t9 & 255); $__astroPHP_M[$t8 + 1] = chr(($t9 >> 8) & 255); $__astroPHP_M[$t8 + 2] = chr(($t9 >> 16) & 255); $__astroPHP_M[$t8 + 3] = chr(($t9 >> 24) & 255);
$t10 = $l0; $t11 = $l3; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$__astroPHP_M[$t10] = chr($t11 & 255); $__astroPHP_M[$t10 + 1] = chr(($t11 >> 8) & 255); $__astroPHP_M[$t10 + 2] = chr(($t11 >> 16) & 255); $__astroPHP_M[$t10 + 3] = chr(($t11 >> 24) & 255);
$__astroPHP_G0 = ($l2 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f1285($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l2 = 0;
do {
do {
$t0 = $l1 + 56; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l3 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = $l1 + 52; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$t2 = ($l3 !== (unpack('V', $__astroPHP_M, $t1)[1]));
if ($t2) { break 1; }
break 2;
} while (false);
do {
$t3 = $l3; if ($t3 < 0 || $t3 + 1 > $__astroPHP_N) __oob($t3);
$l4 = ord($__astroPHP_M[$t3]);
$l5 = ($l4 + 4294967248) & 0xFFFFFFFF;
$t4 = (($l5 & 255) < 10);
if ($t4) { break 1; }
$l4 = $l4 | 32;
$t5 = (((($l4 + 4294967199) & 0xFFFFFFFF) & 255) > 5);
if ($t5) { break 2; }
$l5 = ($l4 + 4294967209) & 0xFFFFFFFF;
} while (false);
$l2 = 1;
$t6 = $l1 + 56; $t7 = ($l3 + 1) & 0xFFFFFFFF; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$__astroPHP_M[$t6] = chr($t7 & 255); $__astroPHP_M[$t6 + 1] = chr(($t7 >> 8) & 255); $__astroPHP_M[$t6 + 2] = chr(($t7 >> 16) & 255); $__astroPHP_M[$t6 + 3] = chr(($t7 >> 24) & 255);
$l5 = $l5 & 255;
} while (false);
$t8 = $l0 + 4; $t9 = $l5; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$__astroPHP_M[$t8] = chr($t9 & 255); $__astroPHP_M[$t8 + 1] = chr(($t9 >> 8) & 255); $__astroPHP_M[$t8 + 2] = chr(($t9 >> 16) & 255); $__astroPHP_M[$t8 + 3] = chr(($t9 >> 24) & 255);
$t10 = $l0; $t11 = $l2; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$__astroPHP_M[$t10] = chr($t11 & 255); $__astroPHP_M[$t10 + 1] = chr(($t11 >> 8) & 255); $__astroPHP_M[$t10 + 2] = chr(($t11 >> 16) & 255); $__astroPHP_M[$t10 + 3] = chr(($t11 >> 24) & 255);
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f1286($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l2 = ($__astroPHP_G0 - 16) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
$l3 = 0;
$l4 = 1;
$l5 = 4;
while (true) {
\AstroPHP\Internal\Budget::tick();
do {
do {
$t0 = ($l5 === 0);
if ($t0) { break 1; }
f1285(($l2 + 8) & 0xFFFFFFFF, $l1);
$t1 = $l2 + 8; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$t2 = (unpack('V', $__astroPHP_M, $t1)[1]) & 1;
if ($t2) { break 2; }
$l4 = 0;
} while (false);
$t3 = $l0 + 4; $t4 = $l3; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$__astroPHP_M[$t3] = chr($t4 & 255); $__astroPHP_M[$t3 + 1] = chr(($t4 >> 8) & 255); $__astroPHP_M[$t3 + 2] = chr(($t4 >> 16) & 255); $__astroPHP_M[$t3 + 3] = chr(($t4 >> 24) & 255);
$t5 = $l0; $t6 = $l4; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$__astroPHP_M[$t5] = chr($t6 & 255); $__astroPHP_M[$t5 + 1] = chr(($t6 >> 8) & 255); $__astroPHP_M[$t5 + 2] = chr(($t6 >> 16) & 255); $__astroPHP_M[$t5 + 3] = chr(($t6 >> 24) & 255);
$__astroPHP_G0 = ($l2 + 16) & 0xFFFFFFFF;
return;
} while (false);
$l5 = ($l5 + 4294967295) & 0xFFFFFFFF;
$t7 = $l2 + 12; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$l3 = (unpack('V', $__astroPHP_M, $t7)[1]) | (($l3 << (4 & 31)) & 0xFFFFFFFF);
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f1287($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l2 = ($__astroPHP_G0 - 16) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
f1286(($l2 + 8) & 0xFFFFFFFF, $l1);
do {
do {
$t0 = $l2 + 8; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$t1 = (unpack('V', $__astroPHP_M, $t0)[1]) & 1;
if ($t1) { break 1; }
$l3 = 4294967295;
break 2;
} while (false);
do {
$t2 = $l2 + 12; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$l4 = unpack('V', $__astroPHP_M, $t2)[1];
$t3 = (((($l4 ^ 55296) + 4293853184) & 0xFFFFFFFF) < 4293855232);
if ($t3) { break 1; }
$l3 = 0;
$t4 = ($l4 !== 4294967295);
if ($t4) { break 2; }
} while (false);
$l3 = 2;
$t5 = ($l4 > 56319);
if ($t5) { break 1; }
$t6 = f621(($l1 + 48) & 0xFFFFFFFF);
$t7 = (($t6 & 16776961) !== 7691265);
if ($t7) { break 1; }
$l3 = 2;
$t8 = $l1 + 56; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$l5 = unpack('V', $__astroPHP_M, $t8)[1];
$t9 = $l1 + 56; $t10 = ($l5 + 2) & 0xFFFFFFFF; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$__astroPHP_M[$t9] = chr($t10 & 255); $__astroPHP_M[$t9 + 1] = chr(($t10 >> 8) & 255); $__astroPHP_M[$t9 + 2] = chr(($t10 >> 16) & 255); $__astroPHP_M[$t9 + 3] = chr(($t10 >> 24) & 255);
f1286($l2, $l1);
do {
do {
$t11 = $l2; if ($t11 < 0 || $t11 + 4 > $__astroPHP_N) __oob($t11);
$t12 = ((unpack('V', $__astroPHP_M, $t11)[1]) !== 1);
if ($t12) { break 1; }
$t13 = $l2 + 4; if ($t13 < 0 || $t13 + 4 > $__astroPHP_N) __oob($t13);
$l6 = unpack('V', $__astroPHP_M, $t13)[1];
$t14 = (($l6 & 4294966272) === 56320);
if ($t14) { break 2; }
} while (false);
$t15 = $l1 + 56; $t16 = $l5; if ($t15 < 0 || $t15 + 4 > $__astroPHP_N) __oob($t15);
$__astroPHP_M[$t15] = chr($t16 & 255); $__astroPHP_M[$t15 + 1] = chr(($t16 >> 8) & 255); $__astroPHP_M[$t15 + 2] = chr(($t16 >> 16) & 255); $__astroPHP_M[$t15 + 3] = chr(($t16 >> 24) & 255);
break 2;
} while (false);
$l4 = ((((($l4 << (10 & 31)) & 0xFFFFFFFF) + $l6) & 0xFFFFFFFF) + 4238353408) & 0xFFFFFFFF;
$l3 = 1;
} while (false);
$t17 = $l0 + 4; $t18 = $l4; if ($t17 < 0 || $t17 + 4 > $__astroPHP_N) __oob($t17);
$__astroPHP_M[$t17] = chr($t18 & 255); $__astroPHP_M[$t17 + 1] = chr(($t18 >> 8) & 255); $__astroPHP_M[$t17 + 2] = chr(($t18 >> 16) & 255); $__astroPHP_M[$t17 + 3] = chr(($t18 >> 24) & 255);
$t19 = $l0; $t20 = $l3; if ($t19 < 0 || $t19 + 4 > $__astroPHP_N) __oob($t19);
$__astroPHP_M[$t19] = chr($t20 & 255); $__astroPHP_M[$t19 + 1] = chr(($t20 >> 8) & 255); $__astroPHP_M[$t19 + 2] = chr(($t20 >> 16) & 255); $__astroPHP_M[$t19 + 3] = chr(($t20 >> 24) & 255);
$__astroPHP_G0 = ($l2 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f1288($l0) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$t0 = f1289();
f306(($l0 + 152) & 0xFFFFFFFF, $t0);
$t1 = $l0 + 52; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$t2 = $l0 + 56; $t3 = unpack('V', $__astroPHP_M, $t1)[1]; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$__astroPHP_M[$t2] = chr($t3 & 255); $__astroPHP_M[$t2 + 1] = chr(($t3 >> 8) & 255); $__astroPHP_M[$t2 + 2] = chr(($t3 >> 16) & 255); $__astroPHP_M[$t2 + 3] = chr(($t3 >> 24) & 255);
return 0;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f1289() {
\AstroPHP\Internal\Budget::enter();
try {
$t0 = f509(1073876, 4, 1073880, 26);
return $t0;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f1290($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l2 = ($__astroPHP_G0 - 16) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
f1284(($l2 + 8) & 0xFFFFFFFF, $l1);
$l3 = 4294967295;
do {
do {
$t0 = $l2 + 8; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l4 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = ($l4 === 4294967295);
if ($t1) { break 1; }
$t2 = $l1 + 56; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$l5 = unpack('V', $__astroPHP_M, $t2)[1];
$t3 = $l1 + 52; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$t4 = ($l5 === (unpack('V', $__astroPHP_M, $t3)[1]));
if ($t4) { break 1; }
$t5 = $l5; if ($t5 < 0 || $t5 + 1 > $__astroPHP_N) __oob($t5);
$t6 = ((ord($__astroPHP_M[$t5])) !== 125);
if ($t6) { break 2; }
$t7 = $l2 + 12; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$l6 = unpack('V', $__astroPHP_M, $t7)[1];
$t8 = $l1 + 56; $t9 = ($l5 + 1) & 0xFFFFFFFF; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$__astroPHP_M[$t8] = chr($t9 & 255); $__astroPHP_M[$t8 + 1] = chr(($t9 >> 8) & 255); $__astroPHP_M[$t8 + 2] = chr(($t9 >> 16) & 255); $__astroPHP_M[$t8 + 3] = chr(($t9 >> 24) & 255);
$l3 = $l4;
break 2;
} while (false);
} while (false);
$t10 = $l0 + 4; $t11 = $l6; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$__astroPHP_M[$t10] = chr($t11 & 255); $__astroPHP_M[$t10 + 1] = chr(($t11 >> 8) & 255); $__astroPHP_M[$t10 + 2] = chr(($t11 >> 16) & 255); $__astroPHP_M[$t10 + 3] = chr(($t11 >> 24) & 255);
$t12 = $l0; $t13 = $l3; if ($t12 < 0 || $t12 + 4 > $__astroPHP_N) __oob($t12);
$__astroPHP_M[$t12] = chr($t13 & 255); $__astroPHP_M[$t12 + 1] = chr(($t13 >> 8) & 255); $__astroPHP_M[$t12 + 2] = chr(($t13 >> 16) & 255); $__astroPHP_M[$t12 + 3] = chr(($t13 >> 24) & 255);
$__astroPHP_G0 = ($l2 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f1291($l0) {
\AstroPHP\Internal\Budget::enter();
try {
$l1 = 0;
$l1 = 1;
do {
$t0 = ((($l0 + 4294967285) & 0xFFFFFFFF) < 2);
if ($t0) { break 1; }
$t1 = ($l0 === 133);
if ($t1) { break 1; }
$t2 = ($l0 === 160);
if ($t2) { break 1; }
$t3 = ($l0 === 5760);
if ($t3) { break 1; }
$t4 = ($l0 === 8239);
if ($t4) { break 1; }
$t5 = ($l0 === 8287);
if ($t5) { break 1; }
$t6 = ($l0 === 12288);
if ($t6) { break 1; }
$t7 = ($l0 === 65279);
if ($t7) { break 1; }
$l1 = (int)(((($l0 + 4294959104) & 0xFFFFFFFF) < 12));
} while (false);
return $l1;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f1292($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$t0 = f514($l0);
$t1 = $l0 + 64; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$t2 = $l0 + 56; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$t3 = $l0 + 48; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$t4 = f570($l1, unpack('V', $__astroPHP_M, $t1)[1], ((unpack('V', $__astroPHP_M, $t2)[1]) - (unpack('V', $__astroPHP_M, $t3)[1])) & 0xFFFFFFFF);
f306(($l0 + 152) & 0xFFFFFFFF, $t4);
return 1;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f1293($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$t0 = f514($l0);
$t1 = (($l0 + 73) & 0xFFFFFFFF); $t2 = 1; if ($t1 < 0 || $t1 + 1 > $__astroPHP_N) __oob($t1);
$__astroPHP_M[$t1] = chr($t2 & 255);
$t3 = $l0 + 64; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$t4 = $l0 + 56; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$t5 = $l0 + 48; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
f579(($l0 + 176) & 0xFFFFFFFF, unpack('V', $__astroPHP_M, $t3)[1], ((unpack('V', $__astroPHP_M, $t4)[1]) - (unpack('V', $__astroPHP_M, $t5)[1])) & 0xFFFFFFFF);
return 2;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f1294($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$t0 = f514($l0);
$t1 = $l0 + 64; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$t2 = $l0 + 56; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$t3 = $l0 + 48; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
f579(($l0 + 176) & 0xFFFFFFFF, unpack('V', $__astroPHP_M, $t1)[1], ((unpack('V', $__astroPHP_M, $t2)[1]) - (unpack('V', $__astroPHP_M, $t3)[1])) & 0xFFFFFFFF);
return 2;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f1295($l0, $l1, $l2) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l3 = 0;
$l3 = ($__astroPHP_G0 - 48) & 0xFFFFFFFF;
$__astroPHP_G0 = $l3;
$t0 = $l3; $t1 = $l1; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$__astroPHP_M[$t0] = chr($t1 & 255); $__astroPHP_M[$t0 + 1] = chr(($t1 >> 8) & 255); $__astroPHP_M[$t0 + 2] = chr(($t1 >> 16) & 255); $__astroPHP_M[$t0 + 3] = chr(($t1 >> 24) & 255);
do {
$t2 = $l0 + 75; if ($t2 < 0 || $t2 + 1 > $__astroPHP_N) __oob($t2);
$t3 = ord($__astroPHP_M[$t2]);
if ($t3) { break 1; }
$t4 = (($l0 + 75) & 0xFFFFFFFF); $t5 = 1; if ($t4 < 0 || $t4 + 1 > $__astroPHP_N) __oob($t4);
$__astroPHP_M[$t4] = chr($t5 & 255);
$t6 = $l2; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$l1 = unpack('V', $__astroPHP_M, $t6)[1];
$t7 = $l2 + 4; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
f672(($l3 + 4) & 0xFFFFFFFF, $l1, ((unpack('V', $__astroPHP_M, $t7)[1]) - $l1) & 0xFFFFFFFF, 1067252, 3, 1067255, 7);
$t8 = $l3 + 4; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$t9 = ((unpack('V', $__astroPHP_M, $t8)[1]) === 4294967295);
if ($t9) { break 1; }
$t10 = $l3 + 12; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$l1 = unpack('V', $__astroPHP_M, $t10)[1];
$t11 = $l3 + 24; $t12 = $l1; if ($t11 < 0 || $t11 + 4 > $__astroPHP_N) __oob($t11);
$__astroPHP_M[$t11] = chr($t12 & 255); $__astroPHP_M[$t11 + 1] = chr(($t12 >> 8) & 255); $__astroPHP_M[$t11 + 2] = chr(($t12 >> 16) & 255); $__astroPHP_M[$t11 + 3] = chr(($t12 >> 24) & 255);
$t13 = $l3 + 4; if ($t13 < 0 || $t13 + 8 > $__astroPHP_N) __oob($t13);
$t14 = $l3 + 16; $t15 = unpack('P', $__astroPHP_M, $t13)[1]; if ($t14 < 0 || $t14 + 8 > $__astroPHP_N) __oob($t14);
__st64($__astroPHP_M, $t14, $t15);
$t16 = $l3 + 20; if ($t16 < 0 || $t16 + 4 > $__astroPHP_N) __oob($t16);
$t17 = $l0 + 216; if ($t17 < 0 || $t17 + 4 > $__astroPHP_N) __oob($t17);
f709(($l3 + 28) & 0xFFFFFFFF, unpack('V', $__astroPHP_M, $t16)[1], $l1, unpack('V', $__astroPHP_M, $t17)[1]);
$t18 = $l3 + 36; if ($t18 < 0 || $t18 + 8 > $__astroPHP_N) __oob($t18);
$t19 = $l2 + 8; $t20 = unpack('P', $__astroPHP_M, $t18)[1]; if ($t19 < 0 || $t19 + 8 > $__astroPHP_N) __oob($t19);
__st64($__astroPHP_M, $t19, $t20);
$t21 = $l3 + 28; if ($t21 < 0 || $t21 + 8 > $__astroPHP_N) __oob($t21);
$t22 = $l2; $t23 = unpack('P', $__astroPHP_M, $t21)[1]; if ($t22 < 0 || $t22 + 8 > $__astroPHP_N) __oob($t22);
__st64($__astroPHP_M, $t22, $t23);
f26(($l3 + 16) & 0xFFFFFFFF);
} while (false);
$t24 = $l3 + 32; $t25 = 24; if ($t24 < 0 || $t24 + 4 > $__astroPHP_N) __oob($t24);
$__astroPHP_M[$t24] = chr($t25 & 255); $__astroPHP_M[$t24 + 1] = chr(($t25 >> 8) & 255); $__astroPHP_M[$t24 + 2] = chr(($t25 >> 16) & 255); $__astroPHP_M[$t24 + 3] = chr(($t25 >> 24) & 255);
$t26 = $l3 + 28; $t27 = $l3; if ($t26 < 0 || $t26 + 4 > $__astroPHP_N) __oob($t26);
$__astroPHP_M[$t26] = chr($t27 & 255); $__astroPHP_M[$t26 + 1] = chr(($t27 >> 8) & 255); $__astroPHP_M[$t26 + 2] = chr(($t27 >> 16) & 255); $__astroPHP_M[$t26 + 3] = chr(($t27 >> 24) & 255);
do {
$t28 = f1296($l2, 1067262, ($l3 + 28) & 0xFFFFFFFF);
$t29 = ($t28 === 0);
if ($t29) { break 1; }
f2990(1065408, 43, ($l3 + 47) & 0xFFFFFFFF, 1065532, 1067276);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__astroPHP_G0 = ($l3 + 48) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f1296($l0, $l1, $l2) {
\AstroPHP\Internal\Budget::enter();
try {
$t0 = f2956($l0, 1087312, $l1, $l2);
return $t0;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

