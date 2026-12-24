<?php
namespace AstroPHP\Internal\Generated;
final class C1038 {
public static function f1038($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
do {
$t0 = $l1 + 12; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l2 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = ($l2 === 0);
if ($t1) { break 1; }
$l2 = __mul32($l2, 48);
$t2 = $l1 + 8; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$l3 = unpack('V', $__astroPHP_M, $t2)[1];
while (true) {
\AstroPHP\Internal\Budget::tick();
$l3 = $l3;
C1048::f1048($l0, $l3);
$l4 = ($l2 + 4294967248) & 0xFFFFFFFF;
$l2 = $l4;
$l3 = ($l3 + 48) & 0xFFFFFFFF;
$t3 = $l4;
if ($t3) { continue 1; }
break;
}
} while (false);
do {
$t4 = $l1 + 24; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$l5 = unpack('V', $__astroPHP_M, $t4)[1];
$t5 = ($l5 === 0);
if ($t5) { break 1; }
do {
$t6 = $l5 + 12; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$l2 = unpack('V', $__astroPHP_M, $t6)[1];
$t7 = ($l2 === 0);
if ($t7) { break 1; }
$l1 = __mul32($l2, 20);
$t8 = $l5 + 8; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$l6 = unpack('V', $__astroPHP_M, $t8)[1];
$l2 = 0;
while (true) {
\AstroPHP\Internal\Budget::tick();
do {
$l3 = $l2;
$l2 = ($l6 + $l3) & 0xFFFFFFFF;
$t9 = $l2; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$l4 = unpack('V', $__astroPHP_M, $t9)[1];
$t10 = ($l4 === 0);
if ($t10) { break 1; }
do {
$t11 = $l0 + 8; if ($t11 < 0 || $t11 + 4 > $__astroPHP_N) __oob($t11);
$l4 = ($l4 - (unpack('V', $__astroPHP_M, $t11)[1])) & 0xFFFFFFFF;
$t12 = $l0 + 12; if ($t12 < 0 || $t12 + 4 > $__astroPHP_N) __oob($t12);
$t13 = ($l4 < (unpack('V', $__astroPHP_M, $t12)[1]));
if ($t13) { break 1; }
C1028::f1028($l0, $l2);
break 2;
} while (false);
$t14 = $l0 + 16; if ($t14 < 0 || $t14 + 4 > $__astroPHP_N) __oob($t14);
$t15 = $l2; $t16 = ((unpack('V', $__astroPHP_M, $t14)[1]) + $l4) & 0xFFFFFFFF; if ($t15 < 0 || $t15 + 4 > $__astroPHP_N) __oob($t15);
$__astroPHP_M[$t15] = chr($t16 & 255); $__astroPHP_M[$t15 + 1] = chr(($t16 >> 8) & 255); $__astroPHP_M[$t15 + 2] = chr(($t16 >> 16) & 255); $__astroPHP_M[$t15 + 3] = chr(($t16 >> 24) & 255);
} while (false);
C1029::f1029($l0, ($l2 + 8) & 0xFFFFFFFF);
do {
$l2 = ($l2 + 4) & 0xFFFFFFFF;
$t17 = $l2; if ($t17 < 0 || $t17 + 4 > $__astroPHP_N) __oob($t17);
$l4 = unpack('V', $__astroPHP_M, $t17)[1];
$t18 = ($l4 === 0);
if ($t18) { break 1; }
do {
$t19 = $l0 + 8; if ($t19 < 0 || $t19 + 4 > $__astroPHP_N) __oob($t19);
$l4 = ($l4 - (unpack('V', $__astroPHP_M, $t19)[1])) & 0xFFFFFFFF;
$t20 = $l0 + 12; if ($t20 < 0 || $t20 + 4 > $__astroPHP_N) __oob($t20);
$t21 = ($l4 < (unpack('V', $__astroPHP_M, $t20)[1]));
if ($t21) { break 1; }
C1028::f1028($l0, $l2);
break 2;
} while (false);
$t22 = $l0 + 16; if ($t22 < 0 || $t22 + 4 > $__astroPHP_N) __oob($t22);
$t23 = $l2; $t24 = ((unpack('V', $__astroPHP_M, $t22)[1]) + $l4) & 0xFFFFFFFF; if ($t23 < 0 || $t23 + 4 > $__astroPHP_N) __oob($t23);
$__astroPHP_M[$t23] = chr($t24 & 255); $__astroPHP_M[$t23 + 1] = chr(($t24 >> 8) & 255); $__astroPHP_M[$t23 + 2] = chr(($t24 >> 16) & 255); $__astroPHP_M[$t23 + 3] = chr(($t24 >> 24) & 255);
} while (false);
$l3 = ($l3 + 20) & 0xFFFFFFFF;
$l2 = $l3;
$t25 = ($l1 !== $l3);
if ($t25) { continue 1; }
break;
}
} while (false);
C1049::f1049($l0, ($l5 + 24) & 0xFFFFFFFF);
$t26 = $l5 + 44; if ($t26 < 0 || $t26 + 4 > $__astroPHP_N) __oob($t26);
$l2 = unpack('V', $__astroPHP_M, $t26)[1];
$t27 = ($l2 === 0);
if ($t27) { break 1; }
do {
$t28 = $l2; if ($t28 < 0 || $t28 + 4 > $__astroPHP_N) __oob($t28);
$l3 = unpack('V', $__astroPHP_M, $t28)[1];
$t29 = ($l3 === 0);
if ($t29) { break 1; }
do {
$t30 = $l0 + 8; if ($t30 < 0 || $t30 + 4 > $__astroPHP_N) __oob($t30);
$l3 = ($l3 - (unpack('V', $__astroPHP_M, $t30)[1])) & 0xFFFFFFFF;
$t31 = $l0 + 12; if ($t31 < 0 || $t31 + 4 > $__astroPHP_N) __oob($t31);
$t32 = ($l3 < (unpack('V', $__astroPHP_M, $t31)[1]));
if ($t32) { break 1; }
C1028::f1028($l0, $l2);
break 2;
} while (false);
$t33 = $l0 + 16; if ($t33 < 0 || $t33 + 4 > $__astroPHP_N) __oob($t33);
$t34 = $l2; $t35 = ((unpack('V', $__astroPHP_M, $t33)[1]) + $l3) & 0xFFFFFFFF; if ($t34 < 0 || $t34 + 4 > $__astroPHP_N) __oob($t34);
$__astroPHP_M[$t34] = chr($t35 & 255); $__astroPHP_M[$t34 + 1] = chr(($t35 >> 8) & 255); $__astroPHP_M[$t34 + 2] = chr(($t35 >> 16) & 255); $__astroPHP_M[$t34 + 3] = chr(($t35 >> 24) & 255);
} while (false);
C1031::f1031($l0, ($l2 + 8) & 0xFFFFFFFF);
$t36 = $l2 + 4; if ($t36 < 0 || $t36 + 4 > $__astroPHP_N) __oob($t36);
$l3 = unpack('V', $__astroPHP_M, $t36)[1];
$t37 = ($l3 === 0);
if ($t37) { break 1; }
do {
$t38 = $l0 + 8; if ($t38 < 0 || $t38 + 4 > $__astroPHP_N) __oob($t38);
$l3 = ($l3 - (unpack('V', $__astroPHP_M, $t38)[1])) & 0xFFFFFFFF;
$t39 = $l0 + 12; if ($t39 < 0 || $t39 + 4 > $__astroPHP_N) __oob($t39);
$t40 = ($l3 < (unpack('V', $__astroPHP_M, $t39)[1]));
if ($t40) { break 1; }
C1028::f1028($l0, ($l2 + 4) & 0xFFFFFFFF);
return;
} while (false);
$t41 = $l0 + 16; if ($t41 < 0 || $t41 + 4 > $__astroPHP_N) __oob($t41);
$t42 = $l2 + 4; $t43 = ((unpack('V', $__astroPHP_M, $t41)[1]) + $l3) & 0xFFFFFFFF; if ($t42 < 0 || $t42 + 4 > $__astroPHP_N) __oob($t42);
$__astroPHP_M[$t42] = chr($t43 & 255); $__astroPHP_M[$t42 + 1] = chr(($t43 >> 8) & 255); $__astroPHP_M[$t42 + 2] = chr(($t43 >> 16) & 255); $__astroPHP_M[$t42 + 3] = chr(($t43 >> 24) & 255);
} while (false);
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
