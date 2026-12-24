<?php
namespace AstroPHP\Internal\Generated;
final class C1063 {
public static function f1063($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
do {
do {
$t0 = $l1 + 4; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l2 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = ($l2 === 0);
if ($t1) { break 1; }
$l3 = ($l2 << (4 & 31)) & 0xFFFFFFFF;
$t2 = $l1; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$l4 = unpack('V', $__astroPHP_M, $t2)[1];
$l1 = 0;
while (true) {
\AstroPHP\Internal\Budget::tick();
do {
do {
$l1 = $l1;
$l5 = ($l4 + $l1) & 0xFFFFFFFF;
$t3 = $l5; if ($t3 < 0 || $t3 + 1 > $__astroPHP_N) __oob($t3);
$l6 = ord($__astroPHP_M[$t3]);
$l2 = (int)(($l6 < 40));
$t4 = $l2;
if ($t4) { break 1; }
do {
do {
do {
$t5 = ($l6 + 4294967248) & 0xFFFFFFFF;
if ($t5 === 0) { break 4; } elseif ($t5 === 1) { break 4; } elseif ($t5 === 2) { break 4; } elseif ($t5 === 3) { break 1; } elseif ($t5 === 4) { break 1; } elseif ($t5 === 5) { break 1; } elseif ($t5 === 6) { break 1; } elseif ($t5 === 7) { break 1; } elseif ($t5 === 8) { break 1; } elseif ($t5 === 9) { break 1; } elseif ($t5 === 10) { break 1; } elseif ($t5 === 11) { break 1; } elseif ($t5 === 12) { break 1; } elseif ($t5 === 13) { break 1; } elseif ($t5 === 14) { break 1; } elseif ($t5 === 15) { break 1; } elseif ($t5 === 16) { break 2; } elseif ($t5 === 17) { break 3; } else { break 4; }
} while (false);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t6 = (((($l4 + $l1) & 0xFFFFFFFF) + 4) & 0xFFFFFFFF); if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$l2 = unpack('V', $__astroPHP_M, $t6)[1];
$t7 = $l2; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$l5 = unpack('V', $__astroPHP_M, $t7)[1];
$t8 = ($l5 === 0);
if ($t8) { break 1; }
do {
$t9 = $l0 + 8; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$l5 = ($l5 - (unpack('V', $__astroPHP_M, $t9)[1])) & 0xFFFFFFFF;
$t10 = $l0 + 12; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$t11 = ($l5 < (unpack('V', $__astroPHP_M, $t10)[1]));
if ($t11) { break 1; }
C1028::f1028($l0, $l2);
break 2;
} while (false);
$t12 = $l0 + 16; if ($t12 < 0 || $t12 + 4 > $__astroPHP_N) __oob($t12);
$t13 = $l2; $t14 = ((unpack('V', $__astroPHP_M, $t12)[1]) + $l5) & 0xFFFFFFFF; if ($t13 < 0 || $t13 + 4 > $__astroPHP_N) __oob($t13);
$__astroPHP_M[$t13] = chr($t14 & 255); $__astroPHP_M[$t13 + 1] = chr(($t14 >> 8) & 255); $__astroPHP_M[$t13 + 2] = chr(($t14 >> 16) & 255); $__astroPHP_M[$t13 + 3] = chr(($t14 >> 24) & 255);
} while (false);
C1029::f1029($l0, ($l2 + 8) & 0xFFFFFFFF);
$t15 = $l2 + 4; if ($t15 < 0 || $t15 + 4 > $__astroPHP_N) __oob($t15);
$l5 = unpack('V', $__astroPHP_M, $t15)[1];
$t16 = ($l5 === 0);
if ($t16) { break 3; }
do {
$t17 = $l0 + 8; if ($t17 < 0 || $t17 + 4 > $__astroPHP_N) __oob($t17);
$l5 = ($l5 - (unpack('V', $__astroPHP_M, $t17)[1])) & 0xFFFFFFFF;
$t18 = $l0 + 12; if ($t18 < 0 || $t18 + 4 > $__astroPHP_N) __oob($t18);
$t19 = ($l5 < (unpack('V', $__astroPHP_M, $t18)[1]));
if ($t19) { break 1; }
C1028::f1028($l0, ($l2 + 4) & 0xFFFFFFFF);
break 4;
} while (false);
$t20 = $l0 + 16; if ($t20 < 0 || $t20 + 4 > $__astroPHP_N) __oob($t20);
$t21 = $l2 + 4; $t22 = ((unpack('V', $__astroPHP_M, $t20)[1]) + $l5) & 0xFFFFFFFF; if ($t21 < 0 || $t21 + 4 > $__astroPHP_N) __oob($t21);
$__astroPHP_M[$t21] = chr($t22 & 255); $__astroPHP_M[$t21 + 1] = chr(($t22 >> 8) & 255); $__astroPHP_M[$t21 + 2] = chr(($t22 >> 16) & 255); $__astroPHP_M[$t21 + 3] = chr(($t22 >> 24) & 255);
break 3;
} while (false);
do {
$l2 = ($l4 + $l1) & 0xFFFFFFFF;
$l5 = ($l2 + 4) & 0xFFFFFFFF;
$t23 = $l5; if ($t23 < 0 || $t23 + 4 > $__astroPHP_N) __oob($t23);
$l6 = unpack('V', $__astroPHP_M, $t23)[1];
$t24 = ($l6 === 0);
if ($t24) { break 1; }
do {
$t25 = $l0 + 8; if ($t25 < 0 || $t25 + 4 > $__astroPHP_N) __oob($t25);
$l6 = ($l6 - (unpack('V', $__astroPHP_M, $t25)[1])) & 0xFFFFFFFF;
$t26 = $l0 + 12; if ($t26 < 0 || $t26 + 4 > $__astroPHP_N) __oob($t26);
$t27 = ($l6 < (unpack('V', $__astroPHP_M, $t26)[1]));
if ($t27) { break 1; }
C1028::f1028($l0, $l5);
break 2;
} while (false);
$t28 = $l0 + 16; if ($t28 < 0 || $t28 + 4 > $__astroPHP_N) __oob($t28);
$t29 = $l5; $t30 = ((unpack('V', $__astroPHP_M, $t28)[1]) + $l6) & 0xFFFFFFFF; if ($t29 < 0 || $t29 + 4 > $__astroPHP_N) __oob($t29);
$__astroPHP_M[$t29] = chr($t30 & 255); $__astroPHP_M[$t29 + 1] = chr(($t30 >> 8) & 255); $__astroPHP_M[$t29 + 2] = chr(($t30 >> 16) & 255); $__astroPHP_M[$t29 + 3] = chr(($t30 >> 24) & 255);
} while (false);
$l2 = ($l2 + 8) & 0xFFFFFFFF;
$t31 = $l2; if ($t31 < 0 || $t31 + 4 > $__astroPHP_N) __oob($t31);
$l5 = unpack('V', $__astroPHP_M, $t31)[1];
$t32 = ($l5 === 0);
if ($t32) { break 2; }
do {
$t33 = $l0 + 8; if ($t33 < 0 || $t33 + 4 > $__astroPHP_N) __oob($t33);
$l5 = ($l5 - (unpack('V', $__astroPHP_M, $t33)[1])) & 0xFFFFFFFF;
$t34 = $l0 + 12; if ($t34 < 0 || $t34 + 4 > $__astroPHP_N) __oob($t34);
$t35 = ($l5 < (unpack('V', $__astroPHP_M, $t34)[1]));
if ($t35) { break 1; }
C1028::f1028($l0, $l2);
break 3;
} while (false);
$t36 = $l0 + 16; if ($t36 < 0 || $t36 + 4 > $__astroPHP_N) __oob($t36);
$t37 = $l2; $t38 = ((unpack('V', $__astroPHP_M, $t36)[1]) + $l5) & 0xFFFFFFFF; if ($t37 < 0 || $t37 + 4 > $__astroPHP_N) __oob($t37);
$__astroPHP_M[$t37] = chr($t38 & 255); $__astroPHP_M[$t37 + 1] = chr(($t38 >> 8) & 255); $__astroPHP_M[$t37 + 2] = chr(($t38 >> 16) & 255); $__astroPHP_M[$t37 + 3] = chr(($t38 >> 24) & 255);
break 2;
} while (false);
do {
do {
$t39 = $l2;
if ($t39) { break 1; }
$t40 = ((($l6 + 4294967248) & 0xFFFFFFFF) <= 2);
if ($t40) { break 1; }
$l2 = 0;
break 2;
} while (false);
$l2 = $l5;
} while (false);
$l2 = $l2;
$t41 = ($l2 === 0);
if ($t41) { break 4; }
C1029::f1029($l0, $l2);
} while (false);
$l2 = ($l1 + 16) & 0xFFFFFFFF;
$l1 = $l2;
$t42 = ($l3 !== $l2);
if ($t42) { continue 1; }
break;
}
} while (false);
return;
} while (false);
C1902::f1902(1110908);
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
