<?php
namespace AstroPHP\Internal\Generated;
final class C1083 {
public static function f1083($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$t0 = $l1 + 8; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l2 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = $l1 + 12; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$l3 = ($l2 + (((unpack('V', $__astroPHP_M, $t1)[1]) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l4 = $l2;
$l5 = $l2;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l6 = $l5;
$l5 = ($l6 + 8) & 0xFFFFFFFF;
$t2 = $l4;
$l4 = (int)(($l6 === $l3));
$l2 = ($l4) ? $t2 : $l5;
do {
do {
$t3 = ($l4 === 0);
if ($t3) { break 1; }
$l7 = 0;
break 2;
} while (false);
$l4 = $l2;
$l5 = $l5;
$l7 = $l6;
$t4 = $l6; if ($t4 < 0 || $t4 + 1 > $__astroPHP_N) __oob($t4);
$t5 = ((ord($__astroPHP_M[$t4])) === 255);
if ($t5) { continue 2; }
} while (false);
do {
do {
$l4 = $l7;
$t6 = ($l4 === 0);
if ($t6) { break 1; }
$t7 = $l4 + 4; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$l6 = unpack('V', $__astroPHP_M, $t7)[1];
do {
do {
do {
do {
$t8 = $l4; if ($t8 < 0 || $t8 + 1 > $__astroPHP_N) __oob($t8);
$t9 = ord($__astroPHP_M[$t8]);
if ($t9 === 0) { break 1; } elseif ($t9 === 1) { break 2; } elseif ($t9 === 2) { break 3; } elseif ($t9 === 3) { break 4; } else { break 1; }
} while (false);
do {
$t10 = $l6; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$l4 = unpack('V', $__astroPHP_M, $t10)[1];
$t11 = ($l4 === 0);
if ($t11) { break 1; }
do {
$t12 = $l0 + 8; if ($t12 < 0 || $t12 + 4 > $__astroPHP_N) __oob($t12);
$l4 = ($l4 - (unpack('V', $__astroPHP_M, $t12)[1])) & 0xFFFFFFFF;
$t13 = $l0 + 12; if ($t13 < 0 || $t13 + 4 > $__astroPHP_N) __oob($t13);
$t14 = ($l4 < (unpack('V', $__astroPHP_M, $t13)[1]));
if ($t14) { break 1; }
C1028::f1028($l0, $l6);
break 2;
} while (false);
$t15 = $l0 + 16; if ($t15 < 0 || $t15 + 4 > $__astroPHP_N) __oob($t15);
$t16 = $l6; $t17 = ((unpack('V', $__astroPHP_M, $t15)[1]) + $l4) & 0xFFFFFFFF; if ($t16 < 0 || $t16 + 4 > $__astroPHP_N) __oob($t16);
$__astroPHP_M[$t16] = chr($t17 & 255); $__astroPHP_M[$t16 + 1] = chr(($t17 >> 8) & 255); $__astroPHP_M[$t16 + 2] = chr(($t17 >> 16) & 255); $__astroPHP_M[$t16 + 3] = chr(($t17 >> 24) & 255);
} while (false);
$l4 = $l2;
$l5 = $l2;
$t18 = $l6 + 4; if ($t18 < 0 || $t18 + 4 > $__astroPHP_N) __oob($t18);
$l7 = unpack('V', $__astroPHP_M, $t18)[1];
$t19 = ($l7 === 0);
if ($t19) { continue 6; }
do {
$t20 = $l0 + 8; if ($t20 < 0 || $t20 + 4 > $__astroPHP_N) __oob($t20);
$l4 = ($l7 - (unpack('V', $__astroPHP_M, $t20)[1])) & 0xFFFFFFFF;
$t21 = $l0 + 12; if ($t21 < 0 || $t21 + 4 > $__astroPHP_N) __oob($t21);
$t22 = ($l4 < (unpack('V', $__astroPHP_M, $t21)[1]));
if ($t22) { break 1; }
C1028::f1028($l0, ($l6 + 4) & 0xFFFFFFFF);
break 6;
} while (false);
$t23 = $l0 + 16; if ($t23 < 0 || $t23 + 4 > $__astroPHP_N) __oob($t23);
$t24 = $l6 + 4; $t25 = ((unpack('V', $__astroPHP_M, $t23)[1]) + $l4) & 0xFFFFFFFF; if ($t24 < 0 || $t24 + 4 > $__astroPHP_N) __oob($t24);
$__astroPHP_M[$t24] = chr($t25 & 255); $__astroPHP_M[$t24 + 1] = chr(($t25 >> 8) & 255); $__astroPHP_M[$t24 + 2] = chr(($t25 >> 16) & 255); $__astroPHP_M[$t24 + 3] = chr(($t25 >> 24) & 255);
break 5;
} while (false);
C1084::f1084($l0, $l6);
break 4;
} while (false);
do {
$t26 = $l6; if ($t26 < 0 || $t26 + 4 > $__astroPHP_N) __oob($t26);
$l4 = unpack('V', $__astroPHP_M, $t26)[1];
$t27 = ($l4 === 0);
if ($t27) { break 1; }
do {
$t28 = $l0 + 8; if ($t28 < 0 || $t28 + 4 > $__astroPHP_N) __oob($t28);
$l4 = ($l4 - (unpack('V', $__astroPHP_M, $t28)[1])) & 0xFFFFFFFF;
$t29 = $l0 + 12; if ($t29 < 0 || $t29 + 4 > $__astroPHP_N) __oob($t29);
$t30 = ($l4 < (unpack('V', $__astroPHP_M, $t29)[1]));
if ($t30) { break 1; }
C1028::f1028($l0, $l6);
break 2;
} while (false);
$t31 = $l0 + 16; if ($t31 < 0 || $t31 + 4 > $__astroPHP_N) __oob($t31);
$t32 = $l6; $t33 = ((unpack('V', $__astroPHP_M, $t31)[1]) + $l4) & 0xFFFFFFFF; if ($t32 < 0 || $t32 + 4 > $__astroPHP_N) __oob($t32);
$__astroPHP_M[$t32] = chr($t33 & 255); $__astroPHP_M[$t32 + 1] = chr(($t33 >> 8) & 255); $__astroPHP_M[$t32 + 2] = chr(($t33 >> 16) & 255); $__astroPHP_M[$t32 + 3] = chr(($t33 >> 24) & 255);
} while (false);
C1083::f1083($l0, $l6);
$l4 = $l2;
$l5 = $l2;
$t34 = $l6 + 4; if ($t34 < 0 || $t34 + 4 > $__astroPHP_N) __oob($t34);
$l7 = unpack('V', $__astroPHP_M, $t34)[1];
$t35 = ($l7 === 0);
if ($t35) { continue 4; }
do {
$t36 = $l0 + 8; if ($t36 < 0 || $t36 + 4 > $__astroPHP_N) __oob($t36);
$l4 = ($l7 - (unpack('V', $__astroPHP_M, $t36)[1])) & 0xFFFFFFFF;
$t37 = $l0 + 12; if ($t37 < 0 || $t37 + 4 > $__astroPHP_N) __oob($t37);
$t38 = ($l4 < (unpack('V', $__astroPHP_M, $t37)[1]));
if ($t38) { break 1; }
C1028::f1028($l0, ($l6 + 4) & 0xFFFFFFFF);
break 4;
} while (false);
$t39 = $l0 + 16; if ($t39 < 0 || $t39 + 4 > $__astroPHP_N) __oob($t39);
$t40 = $l6 + 4; $t41 = ((unpack('V', $__astroPHP_M, $t39)[1]) + $l4) & 0xFFFFFFFF; if ($t40 < 0 || $t40 + 4 > $__astroPHP_N) __oob($t40);
$__astroPHP_M[$t40] = chr($t41 & 255); $__astroPHP_M[$t40 + 1] = chr(($t41 >> 8) & 255); $__astroPHP_M[$t40 + 2] = chr(($t41 >> 16) & 255); $__astroPHP_M[$t40 + 3] = chr(($t41 >> 24) & 255);
break 3;
} while (false);
C1085::f1085($l0, $l6);
break 2;
} while (false);
do {
$t42 = $l1 + 24; if ($t42 < 0 || $t42 + 4 > $__astroPHP_N) __oob($t42);
$l2 = unpack('V', $__astroPHP_M, $t42)[1];
$t43 = ($l2 === 0);
if ($t43) { break 1; }
C1049::f1049($l0, $l2);
} while (false);
return;
} while (false);
$l4 = $l2;
$l5 = $l2;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
