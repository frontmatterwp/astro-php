<?php
namespace AstroPHP\Internal\Generated;
final class C1900 {
public static function f1900($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l2 = ($__astroPHP_G0 - 16) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
do {
do {
do {
do {
$t0 = $l1 + 8; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l3 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = $l3 & 33554432;
if ($t1) { break 1; }
$t2 = $l3 & 67108864;
if ($t2) { break 2; }
$t3 = C1897::f1897($l0, $l1);
$t4 = ($t3 === 0);
if ($t4) { break 3; }
$l4 = 1;
break 4;
} while (false);
$t5 = $l0; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$l4 = unpack('V', $__astroPHP_M, $t5)[1];
$l3 = 0;
while (true) {
\AstroPHP\Internal\Budget::tick();
$t6 = ($l4 & 15) + 1155624; if ($t6 < 0 || $t6 + 1 > $__astroPHP_N) __oob($t6);
$t7 = (((((($l2 + 8) & 0xFFFFFFFF) + $l3) & 0xFFFFFFFF) + 7) & 0xFFFFFFFF); $t8 = ord($__astroPHP_M[$t6]); if ($t7 < 0 || $t7 + 1 > $__astroPHP_N) __oob($t7);
$__astroPHP_M[$t7] = chr($t8 & 255);
$l3 = ($l3 + 4294967295) & 0xFFFFFFFF;
$l4 = $l4 >> (4 & 31);
$t9 = $l4;
if ($t9) { continue 1; }
break;
}
$l4 = 1;
$t10 = C1887::f1887($l1, 1, 1172976, 2, ((((($l2 + 8) & 0xFFFFFFFF) + $l3) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF, (0 - $l3) & 0xFFFFFFFF);
$t11 = ($t10 === 0);
if ($t11) { break 2; }
break 3;
} while (false);
$t12 = $l0; if ($t12 < 0 || $t12 + 4 > $__astroPHP_N) __oob($t12);
$l4 = unpack('V', $__astroPHP_M, $t12)[1];
$l3 = 0;
while (true) {
\AstroPHP\Internal\Budget::tick();
$t13 = ($l4 & 15) + 1172978; if ($t13 < 0 || $t13 + 1 > $__astroPHP_N) __oob($t13);
$t14 = (((((($l2 + 8) & 0xFFFFFFFF) + $l3) & 0xFFFFFFFF) + 7) & 0xFFFFFFFF); $t15 = ord($__astroPHP_M[$t13]); if ($t14 < 0 || $t14 + 1 > $__astroPHP_N) __oob($t14);
$__astroPHP_M[$t14] = chr($t15 & 255);
$l3 = ($l3 + 4294967295) & 0xFFFFFFFF;
$l4 = $l4 >> (4 & 31);
$t16 = $l4;
if ($t16) { continue 1; }
break;
}
$l4 = 1;
$t17 = C1887::f1887($l1, 1, 1172976, 2, ((((($l2 + 8) & 0xFFFFFFFF) + $l3) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF, (0 - $l3) & 0xFFFFFFFF);
$t18 = $t17;
if ($t18) { break 2; }
} while (false);
do {
$t19 = $l1; if ($t19 < 0 || $t19 + 4 > $__astroPHP_N) __oob($t19);
$t20 = $l1 + 4; if ($t20 < 0 || $t20 + 4 > $__astroPHP_N) __oob($t20);
$t21 = (unpack('V', $__astroPHP_M, $t20)[1]) + 12; if ($t21 < 0 || $t21 + 4 > $__astroPHP_N) __oob($t21);
$t22 = (__indirect(unpack('V', $__astroPHP_M, $t21)[1], 'I32,I32,I32->I32'))(unpack('V', $__astroPHP_M, $t19)[1], 1172708, 2);
$t23 = ($t22 === 0);
if ($t23) { break 1; }
$l4 = 1;
break 2;
} while (false);
$l3 = ($l0 + 4) & 0xFFFFFFFF;
do {
do {
$t24 = $l1 + 8; if ($t24 < 0 || $t24 + 4 > $__astroPHP_N) __oob($t24);
$l4 = unpack('V', $__astroPHP_M, $t24)[1];
$t25 = $l4 & 33554432;
if ($t25) { break 1; }
$t26 = $l4 & 67108864;
if ($t26) { break 2; }
$t27 = C1897::f1897($l3, $l1);
$l4 = $t27;
break 3;
} while (false);
$t28 = $l3; if ($t28 < 0 || $t28 + 4 > $__astroPHP_N) __oob($t28);
$l4 = unpack('V', $__astroPHP_M, $t28)[1];
$l3 = 0;
while (true) {
\AstroPHP\Internal\Budget::tick();
$t29 = ($l4 & 15) + 1155624; if ($t29 < 0 || $t29 + 1 > $__astroPHP_N) __oob($t29);
$t30 = (((((($l2 + 8) & 0xFFFFFFFF) + $l3) & 0xFFFFFFFF) + 7) & 0xFFFFFFFF); $t31 = ord($__astroPHP_M[$t29]); if ($t30 < 0 || $t30 + 1 > $__astroPHP_N) __oob($t30);
$__astroPHP_M[$t30] = chr($t31 & 255);
$l3 = ($l3 + 4294967295) & 0xFFFFFFFF;
$l4 = $l4 >> (4 & 31);
$t32 = $l4;
if ($t32) { continue 1; }
break;
}
$t33 = C1887::f1887($l1, 1, 1172976, 2, ((((($l2 + 8) & 0xFFFFFFFF) + $l3) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF, (0 - $l3) & 0xFFFFFFFF);
$l4 = $t33;
break 2;
} while (false);
$t34 = $l3; if ($t34 < 0 || $t34 + 4 > $__astroPHP_N) __oob($t34);
$l4 = unpack('V', $__astroPHP_M, $t34)[1];
$l3 = 0;
while (true) {
\AstroPHP\Internal\Budget::tick();
$t35 = ($l4 & 15) + 1172978; if ($t35 < 0 || $t35 + 1 > $__astroPHP_N) __oob($t35);
$t36 = (((((($l2 + 8) & 0xFFFFFFFF) + $l3) & 0xFFFFFFFF) + 7) & 0xFFFFFFFF); $t37 = ord($__astroPHP_M[$t35]); if ($t36 < 0 || $t36 + 1 > $__astroPHP_N) __oob($t36);
$__astroPHP_M[$t36] = chr($t37 & 255);
$l3 = ($l3 + 4294967295) & 0xFFFFFFFF;
$l4 = $l4 >> (4 & 31);
$t38 = $l4;
if ($t38) { continue 1; }
break;
}
$t39 = C1887::f1887($l1, 1, 1172976, 2, ((((($l2 + 8) & 0xFFFFFFFF) + $l3) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF, (0 - $l3) & 0xFFFFFFFF);
$l4 = $t39;
} while (false);
$__astroPHP_G0 = ($l2 + 16) & 0xFFFFFFFF;
return $l4;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
