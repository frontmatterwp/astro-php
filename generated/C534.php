<?php
namespace AstroPHP\Internal\Generated;
final class C534 {
public static function f534($l0, $l1, $l2, $l3, $l4, $l5) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l6 = $l4;
$l7 = $l5;
do {
do {
do {
do {
do {
do {
$t0 = (($l4 & 255) + 4294967281) & 0xFFFFFFFF;
if ($t0 === 0) { break 1; } elseif ($t0 === 1) { break 5; } elseif ($t0 === 2) { break 5; } elseif ($t0 === 3) { break 5; } elseif ($t0 === 4) { break 5; } elseif ($t0 === 5) { break 5; } elseif ($t0 === 6) { break 5; } elseif ($t0 === 7) { break 5; } elseif ($t0 === 8) { break 5; } elseif ($t0 === 9) { break 5; } elseif ($t0 === 10) { break 5; } elseif ($t0 === 11) { break 5; } elseif ($t0 === 12) { break 5; } elseif ($t0 === 13) { break 5; } elseif ($t0 === 14) { break 5; } elseif ($t0 === 15) { break 5; } elseif ($t0 === 16) { break 5; } elseif ($t0 === 17) { break 5; } elseif ($t0 === 18) { break 5; } elseif ($t0 === 19) { break 5; } elseif ($t0 === 20) { break 5; } elseif ($t0 === 21) { break 5; } elseif ($t0 === 22) { break 2; } elseif ($t0 === 23) { break 5; } elseif ($t0 === 24) { break 5; } elseif ($t0 === 25) { break 5; } elseif ($t0 === 26) { break 5; } elseif ($t0 === 27) { break 5; } elseif ($t0 === 28) { break 5; } elseif ($t0 === 29) { break 5; } elseif ($t0 === 30) { break 5; } elseif ($t0 === 31) { break 5; } elseif ($t0 === 32) { break 5; } elseif ($t0 === 33) { break 3; } elseif ($t0 === 34) { break 3; } elseif ($t0 === 35) { break 3; } else { break 5; }
} while (false);
do {
do {
$t1 = $l1 + 544; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$l1 = unpack('V', $__astroPHP_M, $t1)[1];
$t2 = $l1 + 8; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$l6 = unpack('V', $__astroPHP_M, $t2)[1];
$t3 = $l6 + 16; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$l7 = unpack('V', $__astroPHP_M, $t3)[1];
$t4 = ($l7 >= 20);
if ($t4) { break 1; }
$l4 = 0;
break 2;
} while (false);
$l4 = 0;
$l7 = (($l7 + 4294967276) & 0xFFFFFFFF) & 4294967292;
$t5 = $l6; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$t6 = ($l7 < (unpack('V', $__astroPHP_M, $t5)[1]));
if ($t6) { break 1; }
$t7 = $l6 + 16; $t8 = $l7; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$__astroPHP_M[$t7] = chr($t8 & 255); $__astroPHP_M[$t7 + 1] = chr(($t8 >> 8) & 255); $__astroPHP_M[$t7 + 2] = chr(($t8 >> 16) & 255); $__astroPHP_M[$t7 + 3] = chr(($t8 >> 24) & 255);
$l4 = $l7;
} while (false);
$l6 = $l4;
$l4 = $l6;
do {
$t9 = $l6;
if ($t9) { break 1; }
$t10 = C1786::f1786($l1, 4, 20);
$l4 = $t10;
} while (false);
$l4 = $l4;
$t11 = ($l4 === 0);
if ($t11) { break 5; }
$l6 = $l4;
$l7 = 0;
break 3;
} while (false);
do {
do {
$t12 = $l1 + 544; if ($t12 < 0 || $t12 + 4 > $__astroPHP_N) __oob($t12);
$l1 = unpack('V', $__astroPHP_M, $t12)[1];
$t13 = $l1 + 8; if ($t13 < 0 || $t13 + 4 > $__astroPHP_N) __oob($t13);
$l6 = unpack('V', $__astroPHP_M, $t13)[1];
$t14 = $l6 + 16; if ($t14 < 0 || $t14 + 4 > $__astroPHP_N) __oob($t14);
$l7 = unpack('V', $__astroPHP_M, $t14)[1];
$t15 = ($l7 >= 20);
if ($t15) { break 1; }
$l4 = 0;
break 2;
} while (false);
$l4 = 0;
$l7 = (($l7 + 4294967276) & 0xFFFFFFFF) & 4294967292;
$t16 = $l6; if ($t16 < 0 || $t16 + 4 > $__astroPHP_N) __oob($t16);
$t17 = ($l7 < (unpack('V', $__astroPHP_M, $t16)[1]));
if ($t17) { break 1; }
$t18 = $l6 + 16; $t19 = $l7; if ($t18 < 0 || $t18 + 4 > $__astroPHP_N) __oob($t18);
$__astroPHP_M[$t18] = chr($t19 & 255); $__astroPHP_M[$t18 + 1] = chr(($t19 >> 8) & 255); $__astroPHP_M[$t18 + 2] = chr(($t19 >> 16) & 255); $__astroPHP_M[$t18 + 3] = chr(($t19 >> 24) & 255);
$l4 = $l7;
} while (false);
$l6 = $l4;
$l4 = $l6;
do {
$t20 = $l6;
if ($t20) { break 1; }
$t21 = C1786::f1786($l1, 4, 20);
$l4 = $t21;
} while (false);
$l4 = $l4;
$t22 = ($l4 === 0);
if ($t22) { break 4; }
$l6 = $l4;
$l7 = 1;
break 2;
} while (false);
do {
do {
$t23 = $l1 + 544; if ($t23 < 0 || $t23 + 4 > $__astroPHP_N) __oob($t23);
$l8 = unpack('V', $__astroPHP_M, $t23)[1];
$t24 = $l8 + 8; if ($t24 < 0 || $t24 + 4 > $__astroPHP_N) __oob($t24);
$l7 = unpack('V', $__astroPHP_M, $t24)[1];
$t25 = $l7 + 16; if ($t25 < 0 || $t25 + 4 > $__astroPHP_N) __oob($t25);
$l1 = unpack('V', $__astroPHP_M, $t25)[1];
$t26 = ($l1 >= 20);
if ($t26) { break 1; }
$l6 = 0;
break 2;
} while (false);
$l6 = 0;
$l1 = (($l1 + 4294967276) & 0xFFFFFFFF) & 4294967292;
$t27 = $l7; if ($t27 < 0 || $t27 + 4 > $__astroPHP_N) __oob($t27);
$t28 = ($l1 < (unpack('V', $__astroPHP_M, $t27)[1]));
if ($t28) { break 1; }
$t29 = $l7 + 16; $t30 = $l1; if ($t29 < 0 || $t29 + 4 > $__astroPHP_N) __oob($t29);
$__astroPHP_M[$t29] = chr($t30 & 255); $__astroPHP_M[$t29 + 1] = chr(($t30 >> 8) & 255); $__astroPHP_M[$t29 + 2] = chr(($t30 >> 16) & 255); $__astroPHP_M[$t29 + 3] = chr(($t30 >> 24) & 255);
$l6 = $l1;
} while (false);
$l7 = $l6;
$l6 = $l7;
do {
$t31 = $l7;
if ($t31) { break 1; }
$t32 = C1786::f1786($l8, 4, 20);
$l6 = $t32;
} while (false);
$l1 = $l6;
$l6 = $l1;
$l7 = $l4;
$t33 = ($l1 === 0);
if ($t33) { break 3; }
} while (false);
$l4 = $l6;
$t34 = $l4 + 16; $t35 = 4294967295; if ($t34 < 0 || $t34 + 4 > $__astroPHP_N) __oob($t34);
$__astroPHP_M[$t34] = chr($t35 & 255); $__astroPHP_M[$t34 + 1] = chr(($t35 >> 8) & 255); $__astroPHP_M[$t34 + 2] = chr(($t35 >> 16) & 255); $__astroPHP_M[$t34 + 3] = chr(($t35 >> 24) & 255);
$t36 = $l4 + 12; $t37 = $l5; if ($t36 < 0 || $t36 + 4 > $__astroPHP_N) __oob($t36);
$__astroPHP_M[$t36] = chr($t37 & 255); $__astroPHP_M[$t36 + 1] = chr(($t37 >> 8) & 255); $__astroPHP_M[$t36 + 2] = chr(($t37 >> 16) & 255); $__astroPHP_M[$t36 + 3] = chr(($t37 >> 24) & 255);
$t38 = $l4 + 8; $t39 = $l7; if ($t38 < 0 || $t38 + 1 > $__astroPHP_N) __oob($t38);
$__astroPHP_M[$t38] = chr($t39 & 255);
$t40 = $l4 + 4; $t41 = $l3; if ($t40 < 0 || $t40 + 4 > $__astroPHP_N) __oob($t40);
$__astroPHP_M[$t40] = chr($t41 & 255); $__astroPHP_M[$t40 + 1] = chr(($t41 >> 8) & 255); $__astroPHP_M[$t40 + 2] = chr(($t41 >> 16) & 255); $__astroPHP_M[$t40 + 3] = chr(($t41 >> 24) & 255);
$t42 = $l4; $t43 = $l2; if ($t42 < 0 || $t42 + 4 > $__astroPHP_N) __oob($t42);
$__astroPHP_M[$t42] = chr($t43 & 255); $__astroPHP_M[$t42 + 1] = chr(($t43 >> 8) & 255); $__astroPHP_M[$t42 + 2] = chr(($t43 >> 16) & 255); $__astroPHP_M[$t42 + 3] = chr(($t43 >> 24) & 255);
$l6 = 16;
$l7 = $l4;
} while (false);
$t44 = $l0 + 4; $t45 = $l7; if ($t44 < 0 || $t44 + 4 > $__astroPHP_N) __oob($t44);
$__astroPHP_M[$t44] = chr($t45 & 255); $__astroPHP_M[$t44 + 1] = chr(($t45 >> 8) & 255); $__astroPHP_M[$t44 + 2] = chr(($t45 >> 16) & 255); $__astroPHP_M[$t44 + 3] = chr(($t45 >> 24) & 255);
$t46 = $l0; $t47 = $l6; if ($t46 < 0 || $t46 + 1 > $__astroPHP_N) __oob($t46);
$__astroPHP_M[$t46] = chr($t47 & 255);
return;
} while (false);
C1787::f1787();
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
