<?php
namespace AstroPHP\Internal\Generated;
final class C862 {
public static function f862($l0) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l1 = ($__astroPHP_G0 - 16) & 0xFFFFFFFF;
$__astroPHP_G0 = $l1;
$t0 = $l0 + 12; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l2 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = $l0 + 4; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$l3 = unpack('V', $__astroPHP_M, $t1)[1];
$l4 = __divu((($l2 - $l3) & 0xFFFFFFFF), 96);
do {
$t2 = ($l2 === $l3);
if ($t2) { break 1; }
$l2 = 0;
while (true) {
\AstroPHP\Internal\Budget::tick();
do {
$l5 = $l2;
$l6 = ($l3 + (__mul32($l5, 96))) & 0xFFFFFFFF;
$t3 = $l6 + 32; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$t4 = (__s32((unpack('V', $__astroPHP_M, $t3)[1])) < __s32(2147483650));
if ($t4) { break 1; }
$l7 = ($l6 + 32) & 0xFFFFFFFF;
do {
$t5 = $l6 + 40; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$l8 = unpack('V', $__astroPHP_M, $t5)[1];
$t6 = ($l8 === 0);
if ($t6) { break 1; }
$t7 = $l6 + 36; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$l2 = unpack('V', $__astroPHP_M, $t7)[1];
$l8 = $l8;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l2 = $l2;
C208::f208($l2);
$l2 = ($l2 + 4) & 0xFFFFFFFF;
$l9 = ($l8 + 4294967295) & 0xFFFFFFFF;
$l8 = $l9;
$t8 = $l9;
if ($t8) { continue 1; }
break;
}
} while (false);
C112::f112($l7, 4, 4);
} while (false);
do {
$t9 = $l6 + 80; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$t10 = ((unpack('V', $__astroPHP_M, $t9)[1]) === 0);
if ($t10) { break 1; }
C208::f208(($l6 + 80) & 0xFFFFFFFF);
} while (false);
$l8 = ($l5 + 1) & 0xFFFFFFFF;
$l2 = $l8;
$t11 = ($l8 !== $l4);
if ($t11) { continue 1; }
break;
}
} while (false);
$t12 = $l0; if ($t12 < 0 || $t12 + 4 > $__astroPHP_N) __oob($t12);
$t13 = $l1 + 12; $t14 = unpack('V', $__astroPHP_M, $t12)[1]; if ($t13 < 0 || $t13 + 4 > $__astroPHP_N) __oob($t13);
$__astroPHP_M[$t13] = chr($t14 & 255); $__astroPHP_M[$t13 + 1] = chr(($t14 >> 8) & 255); $__astroPHP_M[$t13 + 2] = chr(($t14 >> 16) & 255); $__astroPHP_M[$t13 + 3] = chr(($t14 >> 24) & 255);
$t15 = $l0 + 8; if ($t15 < 0 || $t15 + 4 > $__astroPHP_N) __oob($t15);
$t16 = $l1 + 8; $t17 = unpack('V', $__astroPHP_M, $t15)[1]; if ($t16 < 0 || $t16 + 4 > $__astroPHP_N) __oob($t16);
$__astroPHP_M[$t16] = chr($t17 & 255); $__astroPHP_M[$t16 + 1] = chr(($t17 >> 8) & 255); $__astroPHP_M[$t16 + 2] = chr(($t17 >> 16) & 255); $__astroPHP_M[$t16 + 3] = chr(($t17 >> 24) & 255);
C112::f112(($l1 + 8) & 0xFFFFFFFF, 16, 96);
$__astroPHP_G0 = ($l1 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
