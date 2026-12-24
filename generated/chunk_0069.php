<?php
namespace AstroValidation;
function f2554($l0) {
global $__hbM, $__hbN;
$l1 = 0;
$l1 = 0;
do {
do {
do {
do {
$t0 = $l0 + 8; if ($t0 + 1 > $__hbN) __oob($t0);
$t1 = ((ord($__hbM[$t0])) + 4294967232) & 0xFFFFFFFF;
if ($t1 === 0) { break 1; } elseif ($t1 === 1) { break 2; } elseif ($t1 === 2) { break 3; } else { break 4; }
} while (false);
$l1 = 1;
$t2 = $l0 + 12; if ($t2 + 4 > $__hbN) __oob($t2);
$l0 = unpack('V', $__hbM, $t2)[1];
$t3 = $l0 + 64; if ($t3 + 1 > $__hbN) __oob($t3);
$t4 = ((ord($__hbM[$t3])) > 1);
if ($t4) { break 3; }
$t5 = $l0 + 52; if ($t5 + 4 > $__hbN) __oob($t5);
$t6 = ((unpack('V', $__hbM, $t5)[1]) === 0);
if ($t6) { break 3; }
$t7 = $l0 + 67; if ($t7 + 1 > $__hbN) __oob($t7);
$l1 = ord($__hbM[$t7]);
break 3;
} while (false);
$t8 = $l0 + 12; if ($t8 + 4 > $__hbN) __oob($t8);
$l1 = unpack('V', $__hbM, $t8)[1];
$t9 = $l1 + 98; if ($t9 + 1 > $__hbN) __oob($t9);
$t10 = ord($__hbM[$t9]);
if ($t10) { break 1; }
$t11 = $l1 + 97; if ($t11 + 1 > $__hbN) __oob($t11);
$l1 = ord($__hbM[$t11]);
break 2;
} while (false);
$l1 = 1;
} while (false);
return $l1 & 1;
}

function f2555($l0, $l1) {
global $__hbM, $__hbN;
$t0 = $l0; $t1 = 4294967295; if ($t0 + 4 > $__hbN) __oob($t0);
$__hbM[$t0] = chr($t1 & 255); $__hbM[$t0 + 1] = chr(($t1 >> 8) & 255); $__hbM[$t0 + 2] = chr(($t1 >> 16) & 255); $__hbM[$t0 + 3] = chr(($t1 >> 24) & 255);
$t2 = $l1 + 4; if ($t2 + 4 > $__hbN) __oob($t2);
$t3 = $l1; if ($t3 + 1 > $__hbN) __oob($t3);
$t4 = (((unpack('V', $__hbM, $t2)[1]) + ((ord($__hbM[$t3])) ? 16 : 52)) & 0xFFFFFFFF); if ($t4 + 8 > $__hbN) __oob($t4);
$t5 = $l0 + 4; $t6 = unpack('P', $__hbM, $t4)[1]; if ($t5 + 8 > $__hbN) __oob($t5);
__st64($__hbM, $t5, $t6);
}

function f2556($l0) {
global $__hbM, $__hbN;
$l1 = 0;
do {
while (true) {
$t0 = $l0; if ($t0 + 1 > $__hbN) __oob($t0);
$l1 = (((ord($__hbM[$t0])) + 4294967272) & 0xFFFFFFFF) & 255;
$t1 = ($l1 >= 15);
if ($t1) { break 2; }
$t2 = (((31745 >> ($l1 & 31)) & 1) === 0);
if ($t2) { break 2; }
$t3 = $l0 + 4; if ($t3 + 4 > $__hbN) __oob($t3);
$t4 = $l1 + 1105940; if ($t4 + 1 > $__hbN) __oob($t4);
$l0 = ((unpack('V', $__hbM, $t3)[1]) + (ord($__hbM[$t4]))) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
return $l0;
}

function f2557($l0) {
global $__hbM, $__hbN;
$l1 = 0;
$l2 = 0;
$l1 = 1;
do {
$t0 = f2549($l0);
$t1 = $t0; if ($t1 + 1 > $__hbN) __oob($t1);
$l2 = ord($__hbM[$t1]);
$t2 = ($l2 === 7);
if ($t2) { break 1; }
$t3 = ($l2 === 27);
if ($t3) { break 1; }
$t4 = f2558($l0);
$l1 = $t4;
} while (false);
return $l1;
}

function f2558($l0) {
global $__hbM, $__hbN;
$l1 = 0;
$l1 = 0;
do {
$t0 = $l0; if ($t0 + 1 > $__hbN) __oob($t0);
$t1 = ((ord($__hbM[$t0])) !== 49);
if ($t1) { break 1; }
$t2 = $l0 + 4; if ($t2 + 4 > $__hbN) __oob($t2);
$t3 = f2557(((unpack('V', $__hbM, $t2)[1]) + 8) & 0xFFFFFFFF);
$l1 = $t3;
} while (false);
return $l1;
}

function f2559($l0) {
global $__hbM, $__hbN;
$t0 = $l0 + 12; if ($t0 + 4 > $__hbN) __oob($t0);
$t1 = $l0 + 24; if ($t1 + 4 > $__hbN) __oob($t1);
return ((unpack('V', $__hbM, $t0)[1]) + ((int)(((unpack('V', $__hbM, $t1)[1]) !== 0)))) & 0xFFFFFFFF;
}

function f2560($l0) {
global $__hbM, $__hbN;
$l1 = 0;
$l1 = 0;
do {
do {
do {
do {
do {
do {
do {
do {
$t0 = $l0; if ($t0 + 1 > $__hbN) __oob($t0);
$t1 = ((ord($__hbM[$t0])) + 4294967264) & 0xFFFFFFFF;
if ($t1 === 0) { break 8; } elseif ($t1 === 1) { break 1; } elseif ($t1 === 2) { break 2; } elseif ($t1 === 3) { break 3; } elseif ($t1 === 4) { break 4; } elseif ($t1 === 5) { break 5; } elseif ($t1 === 6) { break 6; } elseif ($t1 === 7) { break 8; } elseif ($t1 === 8) { break 7; } else { break 8; }
} while (false);
$t2 = $l0 + 4; if ($t2 + 4 > $__hbN) __oob($t2);
$l0 = unpack('V', $__hbM, $t2)[1];
$t3 = $l0 + 16; if ($t3 + 4 > $__hbN) __oob($t3);
$s0 = (unpack('V', $__hbM, $t3)[1]) ? (($l0 + 8) & 0xFFFFFFFF) : 0;
return $s0;
} while (false);
$t4 = $l0 + 4; if ($t4 + 4 > $__hbN) __oob($t4);
$l0 = unpack('V', $__hbM, $t4)[1];
$t5 = $l0 + 32; if ($t5 + 4 > $__hbN) __oob($t5);
$s0 = (unpack('V', $__hbM, $t5)[1]) ? (($l0 + 24) & 0xFFFFFFFF) : 0;
return $s0;
} while (false);
$t6 = $l0 + 4; if ($t6 + 4 > $__hbN) __oob($t6);
$s0 = ((unpack('V', $__hbM, $t6)[1]) + 8) & 0xFFFFFFFF;
return $s0;
} while (false);
$t7 = $l0 + 4; if ($t7 + 4 > $__hbN) __oob($t7);
$s0 = ((unpack('V', $__hbM, $t7)[1]) + 8) & 0xFFFFFFFF;
return $s0;
} while (false);
$t8 = $l0 + 4; if ($t8 + 4 > $__hbN) __oob($t8);
$s0 = ((unpack('V', $__hbM, $t8)[1]) + 8) & 0xFFFFFFFF;
return $s0;
} while (false);
$t9 = $l0 + 4; if ($t9 + 4 > $__hbN) __oob($t9);
$l0 = unpack('V', $__hbM, $t9)[1];
$t10 = $l0 + 8; if ($t10 + 1 > $__hbN) __oob($t10);
$s0 = (ord($__hbM[$t10])) ? 0 : (($l0 + 12) & 0xFFFFFFFF);
return $s0;
} while (false);
$t11 = $l0 + 4; if ($t11 + 4 > $__hbN) __oob($t11);
$l1 = ((unpack('V', $__hbM, $t11)[1]) + 8) & 0xFFFFFFFF;
} while (false);
return $l1;
}

function f2561($l0) {
global $__hbM, $__hbN;
$l1 = 0;
$l1 = 0;
do {
do {
do {
do {
do {
do {
do {
do {
do {
$t0 = $l0; if ($t0 + 1 > $__hbN) __oob($t0);
$t1 = ((ord($__hbM[$t0])) + 4294967264) & 0xFFFFFFFF;
if ($t1 === 0) { break 1; } elseif ($t1 === 1) { break 2; } elseif ($t1 === 2) { break 3; } elseif ($t1 === 3) { break 4; } elseif ($t1 === 4) { break 5; } elseif ($t1 === 5) { break 6; } elseif ($t1 === 6) { break 7; } elseif ($t1 === 7) { break 8; } elseif ($t1 === 8) { break 9; } else { break 1; }
} while (false);
$t2 = $l0 + 4; if ($t2 + 4 > $__hbN) __oob($t2);
$t3 = (unpack('V', $__hbM, $t2)[1]) + 29; if ($t3 + 1 > $__hbN) __oob($t3);
$l1 = ord($__hbM[$t3]);
break 8;
} while (false);
$t4 = $l0 + 4; if ($t4 + 4 > $__hbN) __oob($t4);
$t5 = (unpack('V', $__hbM, $t4)[1]) + 67; if ($t5 + 1 > $__hbN) __oob($t5);
$l1 = ord($__hbM[$t5]);
break 7;
} while (false);
$t6 = $l0 + 4; if ($t6 + 4 > $__hbN) __oob($t6);
$t7 = (unpack('V', $__hbM, $t6)[1]) + 98; if ($t7 + 1 > $__hbN) __oob($t7);
$l1 = ord($__hbM[$t7]);
break 6;
} while (false);
$t8 = $l0 + 4; if ($t8 + 4 > $__hbN) __oob($t8);
$t9 = (unpack('V', $__hbM, $t8)[1]) + 56; if ($t9 + 1 > $__hbN) __oob($t9);
$l1 = ord($__hbM[$t9]);
break 5;
} while (false);
$t10 = $l0 + 4; if ($t10 + 4 > $__hbN) __oob($t10);
$t11 = (unpack('V', $__hbM, $t10)[1]) + 68; if ($t11 + 1 > $__hbN) __oob($t11);
$l1 = ord($__hbM[$t11]);
break 4;
} while (false);
$t12 = $l0 + 4; if ($t12 + 4 > $__hbN) __oob($t12);
$t13 = (unpack('V', $__hbM, $t12)[1]) + 73; if ($t13 + 1 > $__hbN) __oob($t13);
$l1 = ord($__hbM[$t13]);
break 3;
} while (false);
$t14 = $l0 + 4; if ($t14 + 4 > $__hbN) __oob($t14);
$t15 = (unpack('V', $__hbM, $t14)[1]) + 61; if ($t15 + 1 > $__hbN) __oob($t15);
$l1 = ord($__hbM[$t15]);
break 2;
} while (false);
$t16 = $l0 + 4; if ($t16 + 4 > $__hbN) __oob($t16);
$t17 = (unpack('V', $__hbM, $t16)[1]) + 68; if ($t17 + 1 > $__hbN) __oob($t17);
$l1 = ord($__hbM[$t17]);
} while (false);
return $l1 & 1;
}

function f2562($l0) {
return (int)((($l0 & 255) === 4));
}

function f2563($l0) {
return (int)((($l0 & 255) === 2));
}

function f2564($l0) {
return (int)((($l0 & 255) > 2));
}

function f2565($l0) {
global $__hbM, $__hbN;
do {
$t0 = $l0 + 52; if ($t0 + 4 > $__hbN) __oob($t0);
$l0 = unpack('V', $__hbM, $t0)[1];
$t1 = $l0;
if ($t1) { break 1; }
$s0 = 0;
return $s0;
} while (false);
$t2 = f2551($l0);
return $t2;
}

function f2566($l0, $l1, $l2) {
global $__hbM, $__hbN;
$l3 = 0;
$l4 = 0;
$l5 = 0;
do {
do {
do {
do {
$t0 = ($l2 >= $l1);
if ($t0) { break 1; }
$l3 = ($l2 + 1) & 0xFFFFFFFF;
$t1 = ($l3 >= $l1);
if ($t1) { break 2; }
$l4 = ($l2 + 2) & 0xFFFFFFFF;
$t2 = ($l4 >= $l1);
if ($t2) { break 3; }
$l5 = ($l2 + 3) & 0xFFFFFFFF;
$t3 = ($l5 < $l1);
if ($t3) { break 4; }
f2967($l5, $l1, 1105924);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
f2967($l2, $l1, 1105876);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
f2967($l3, $l1, 1105892);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
f2967($l4, $l1, 1105908);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t4 = (($l0 + $l3) & 0xFFFFFFFF); if ($t4 + 1 > $__hbN) __oob($t4);
$t5 = (($l0 + $l2) & 0xFFFFFFFF); if ($t5 + 1 > $__hbN) __oob($t5);
$t6 = (($l0 + $l4) & 0xFFFFFFFF); if ($t6 + 1 > $__hbN) __oob($t6);
$t7 = (($l0 + $l5) & 0xFFFFFFFF); if ($t7 + 1 > $__hbN) __oob($t7);
return (((((ord($__hbM[$t4])) << (8 & 31)) & 0xFFFFFFFF) | (ord($__hbM[$t5]))) | (((ord($__hbM[$t6])) << (16 & 31)) & 0xFFFFFFFF)) | (((ord($__hbM[$t7])) << (24 & 31)) & 0xFFFFFFFF);
}

function f2567($l0, $l1) {
global $__hbM, $__hbN;
$t0 = f2797($l1);
$t1 = $l0 + 92; $t2 = $t0; if ($t1 + 4 > $__hbN) __oob($t1);
$__hbM[$t1] = chr($t2 & 255); $__hbM[$t1 + 1] = chr(($t2 >> 8) & 255); $__hbM[$t1 + 2] = chr(($t2 >> 16) & 255); $__hbM[$t1 + 3] = chr(($t2 >> 24) & 255);
$t3 = $l0 + 84; $t4 = 4294967295; if ($t3 + 8 > $__hbN) __oob($t3);
__st64($__hbM, $t3, $t4);
$t5 = $l0 + 80; $t6 = $l1; if ($t5 + 4 > $__hbN) __oob($t5);
$__hbM[$t5] = chr($t6 & 255); $__hbM[$t5 + 1] = chr(($t6 >> 8) & 255); $__hbM[$t5 + 2] = chr(($t6 >> 16) & 255); $__hbM[$t5 + 3] = chr(($t6 >> 24) & 255);
$t7 = $l0 + 76; $t8 = 0; if ($t7 + 4 > $__hbN) __oob($t7);
$__hbM[$t7] = chr($t8 & 255); $__hbM[$t7 + 1] = chr(($t8 >> 8) & 255); $__hbM[$t7 + 2] = chr(($t8 >> 16) & 255); $__hbM[$t7 + 3] = chr(($t8 >> 24) & 255);
$t9 = $l0 + 68; $t10 = 4; if ($t9 + 8 > $__hbN) __oob($t9);
__st64($__hbM, $t9, $t10);
$t11 = $l0 + 64; $t12 = $l1; if ($t11 + 4 > $__hbN) __oob($t11);
$__hbM[$t11] = chr($t12 & 255); $__hbM[$t11 + 1] = chr(($t12 >> 8) & 255); $__hbM[$t11 + 2] = chr(($t12 >> 16) & 255); $__hbM[$t11 + 3] = chr(($t12 >> 24) & 255);
$t13 = $l0 + 60; $t14 = 0; if ($t13 + 4 > $__hbN) __oob($t13);
$__hbM[$t13] = chr($t14 & 255); $__hbM[$t13 + 1] = chr(($t14 >> 8) & 255); $__hbM[$t13 + 2] = chr(($t14 >> 16) & 255); $__hbM[$t13 + 3] = chr(($t14 >> 24) & 255);
$t15 = $l0 + 52; $t16 = 4; if ($t15 + 8 > $__hbN) __oob($t15);
__st64($__hbM, $t15, $t16);
$t17 = $l0 + 40; $t18 = 0; if ($t17 + 4 > $__hbN) __oob($t17);
$__hbM[$t17] = chr($t18 & 255); $__hbM[$t17 + 1] = chr(($t18 >> 8) & 255); $__hbM[$t17 + 2] = chr(($t18 >> 16) & 255); $__hbM[$t17 + 3] = chr(($t18 >> 24) & 255);
$t19 = $l0 + 28; $t20 = $l1; if ($t19 + 4 > $__hbN) __oob($t19);
$__hbM[$t19] = chr($t20 & 255); $__hbM[$t19 + 1] = chr(($t20 >> 8) & 255); $__hbM[$t19 + 2] = chr(($t20 >> 16) & 255); $__hbM[$t19 + 3] = chr(($t20 >> 24) & 255);
$t21 = $l0 + 24; $t22 = 0; if ($t21 + 4 > $__hbN) __oob($t21);
$__hbM[$t21] = chr($t22 & 255); $__hbM[$t21 + 1] = chr(($t22 >> 8) & 255); $__hbM[$t21 + 2] = chr(($t22 >> 16) & 255); $__hbM[$t21 + 3] = chr(($t22 >> 24) & 255);
$t23 = $l0 + 16; $t24 = 4; if ($t23 + 8 > $__hbN) __oob($t23);
__st64($__hbM, $t23, $t24);
$t25 = $l0 + 8; $t26 = 1; if ($t25 + 8 > $__hbN) __oob($t25);
__st64($__hbM, $t25, $t26);
$t27 = $l0; $t28 = 0; if ($t27 + 8 > $__hbN) __oob($t27);
__st64($__hbM, $t27, $t28);
}

function f2568($l0) {
global $__hbM, $__hbN;
$l1 = 0;
$l2 = 0;
do {
do {
$t0 = $l0 + 8; if ($t0 + 4 > $__hbN) __oob($t0);
$l1 = unpack('V', $__hbM, $t0)[1];
$t1 = $l1 + 16; if ($t1 + 4 > $__hbN) __oob($t1);
$l2 = unpack('V', $__hbM, $t1)[1];
$t2 = ($l2 < 24);
if ($t2) { break 1; }
$l2 = (($l2 + 4294967272) & 0xFFFFFFFF) & 4294967292;
$t3 = $l1; if ($t3 + 4 > $__hbN) __oob($t3);
$t4 = ($l2 < (unpack('V', $__hbM, $t3)[1]));
if ($t4) { break 1; }
$t5 = $l1 + 16; $t6 = $l2; if ($t5 + 4 > $__hbN) __oob($t5);
$__hbM[$t5] = chr($t6 & 255); $__hbM[$t5 + 1] = chr(($t6 >> 8) & 255); $__hbM[$t5 + 2] = chr(($t6 >> 16) & 255); $__hbM[$t5 + 3] = chr(($t6 >> 24) & 255);
break 2;
} while (false);
$t7 = f2853($l0, 4, 24);
$l2 = $t7;
$t8 = $l2;
if ($t8) { break 1; }
f2855();
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t9 = $l2 + 16; $t10 = -4294967296; if ($t9 + 8 > $__hbN) __oob($t9);
__st64($__hbM, $t9, $t10);
$t11 = $l2 + 8; $t12 = 1; if ($t11 + 8 > $__hbN) __oob($t11);
__st64($__hbM, $t11, $t12);
$t13 = $l2; $t14 = 0; if ($t13 + 8 > $__hbN) __oob($t13);
__st64($__hbM, $t13, $t14);
return $l2;
}

function f2569($l0) {
global $__hbM, $__hbN;
$l1 = 0;
$l2 = 0;
do {
do {
$t0 = $l0 + 8; if ($t0 + 4 > $__hbN) __oob($t0);
$l1 = unpack('V', $__hbM, $t0)[1];
$t1 = $l1 + 16; if ($t1 + 4 > $__hbN) __oob($t1);
$l2 = unpack('V', $__hbM, $t1)[1];
$t2 = ($l2 < 12);
if ($t2) { break 1; }
$l2 = (($l2 + 4294967284) & 0xFFFFFFFF) & 4294967292;
$t3 = $l1; if ($t3 + 4 > $__hbN) __oob($t3);
$t4 = ($l2 < (unpack('V', $__hbM, $t3)[1]));
if ($t4) { break 1; }
$t5 = $l1 + 16; $t6 = $l2; if ($t5 + 4 > $__hbN) __oob($t5);
$__hbM[$t5] = chr($t6 & 255); $__hbM[$t5 + 1] = chr(($t6 >> 8) & 255); $__hbM[$t5 + 2] = chr(($t6 >> 16) & 255); $__hbM[$t5 + 3] = chr(($t6 >> 24) & 255);
break 2;
} while (false);
$t7 = f2853($l0, 4, 12);
$l2 = $t7;
$t8 = $l2;
if ($t8) { break 1; }
f2855();
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t9 = $l2 + 8; $t10 = 4294967295; if ($t9 + 4 > $__hbN) __oob($t9);
$__hbM[$t9] = chr($t10 & 255); $__hbM[$t9 + 1] = chr(($t10 >> 8) & 255); $__hbM[$t9 + 2] = chr(($t10 >> 16) & 255); $__hbM[$t9 + 3] = chr(($t10 >> 24) & 255);
$t11 = $l2; $t12 = 0; if ($t11 + 8 > $__hbN) __oob($t11);
__st64($__hbM, $t11, $t12);
return $l2;
}

function f2570($l0) {
global $__hbM, $__hbN;
$l1 = 0;
$l2 = 0;
do {
do {
$t0 = $l0 + 8; if ($t0 + 4 > $__hbN) __oob($t0);
$l1 = unpack('V', $__hbM, $t0)[1];
$t1 = $l1 + 16; if ($t1 + 4 > $__hbN) __oob($t1);
$l2 = unpack('V', $__hbM, $t1)[1];
$t2 = ($l2 < 36);
if ($t2) { break 1; }
$l2 = (($l2 + 4294967260) & 0xFFFFFFFF) & 4294967292;
$t3 = $l1; if ($t3 + 4 > $__hbN) __oob($t3);
$t4 = ($l2 < (unpack('V', $__hbM, $t3)[1]));
if ($t4) { break 1; }
$t5 = $l1 + 16; $t6 = $l2; if ($t5 + 4 > $__hbN) __oob($t5);
$__hbM[$t5] = chr($t6 & 255); $__hbM[$t5 + 1] = chr(($t6 >> 8) & 255); $__hbM[$t5 + 2] = chr(($t6 >> 16) & 255); $__hbM[$t5 + 3] = chr(($t6 >> 24) & 255);
break 2;
} while (false);
$t7 = f2853($l0, 4, 36);
$l2 = $t7;
$t8 = $l2;
if ($t8) { break 1; }
f2855();
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t9 = $l2 + 32; $t10 = 0; if ($t9 + 1 > $__hbN) __oob($t9);
$__hbM[$t9] = chr($t10 & 255);
$t11 = $l2 + 24; $t12 = -4294967296; if ($t11 + 8 > $__hbN) __oob($t11);
__st64($__hbM, $t11, $t12);
$t13 = $l2 + 20; $t14 = $l0; if ($t13 + 4 > $__hbN) __oob($t13);
$__hbM[$t13] = chr($t14 & 255); $__hbM[$t13 + 1] = chr(($t14 >> 8) & 255); $__hbM[$t13 + 2] = chr(($t14 >> 16) & 255); $__hbM[$t13 + 3] = chr(($t14 >> 24) & 255);
$t15 = $l2 + 16; $t16 = 0; if ($t15 + 4 > $__hbN) __oob($t15);
$__hbM[$t15] = chr($t16 & 255); $__hbM[$t15 + 1] = chr(($t16 >> 8) & 255); $__hbM[$t15 + 2] = chr(($t16 >> 16) & 255); $__hbM[$t15 + 3] = chr(($t16 >> 24) & 255);
$t17 = $l2 + 8; $t18 = 4; if ($t17 + 8 > $__hbN) __oob($t17);
__st64($__hbM, $t17, $t18);
$t19 = $l2; $t20 = 0; if ($t19 + 8 > $__hbN) __oob($t19);
__st64($__hbM, $t19, $t20);
return $l2;
}

function f2571($l0) {
global $__hbM, $__hbN;
$l1 = 0;
$l2 = 0;
do {
do {
$t0 = $l0 + 8; if ($t0 + 4 > $__hbN) __oob($t0);
$l1 = unpack('V', $__hbM, $t0)[1];
$t1 = $l1 + 16; if ($t1 + 4 > $__hbN) __oob($t1);
$l2 = unpack('V', $__hbM, $t1)[1];
$t2 = ($l2 < 28);
if ($t2) { break 1; }
$l2 = (($l2 + 4294967268) & 0xFFFFFFFF) & 4294967292;
$t3 = $l1; if ($t3 + 4 > $__hbN) __oob($t3);
$t4 = ($l2 < (unpack('V', $__hbM, $t3)[1]));
if ($t4) { break 1; }
$t5 = $l1 + 16; $t6 = $l2; if ($t5 + 4 > $__hbN) __oob($t5);
$__hbM[$t5] = chr($t6 & 255); $__hbM[$t5 + 1] = chr(($t6 >> 8) & 255); $__hbM[$t5 + 2] = chr(($t6 >> 16) & 255); $__hbM[$t5 + 3] = chr(($t6 >> 24) & 255);
break 2;
} while (false);
$t7 = f2853($l0, 4, 28);
$l2 = $t7;
$t8 = $l2;
if ($t8) { break 1; }
f2855();
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t9 = $l2 + 24; $t10 = 0; if ($t9 + 4 > $__hbN) __oob($t9);
$__hbM[$t9] = chr($t10 & 255); $__hbM[$t9 + 1] = chr(($t10 >> 8) & 255); $__hbM[$t9 + 2] = chr(($t10 >> 16) & 255); $__hbM[$t9 + 3] = chr(($t10 >> 24) & 255);
$t11 = $l2 + 16; $t12 = -4294967296; if ($t11 + 8 > $__hbN) __oob($t11);
__st64($__hbM, $t11, $t12);
$t13 = $l2 + 8; $t14 = 1; if ($t13 + 8 > $__hbN) __oob($t13);
__st64($__hbM, $t13, $t14);
$t15 = $l2; $t16 = 0; if ($t15 + 8 > $__hbN) __oob($t15);
__st64($__hbM, $t15, $t16);
return $l2;
}

function f2572($l0) {
global $__hbM, $__hbN;
global $__hbG0;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l1 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l1;
f2573(($l1 + 8) & 0xFFFFFFFF, $l0);
$t0 = $l1 + 12; if ($t0 + 4 > $__hbN) __oob($t0);
$l2 = unpack('V', $__hbM, $t0)[1];
do {
do {
$t1 = $l0 + 8; if ($t1 + 4 > $__hbN) __oob($t1);
$l3 = unpack('V', $__hbM, $t1)[1];
$t2 = $l3 + 16; if ($t2 + 4 > $__hbN) __oob($t2);
$l4 = unpack('V', $__hbM, $t2)[1];
$t3 = ($l4 < 20);
if ($t3) { break 1; }
$l4 = (($l4 + 4294967276) & 0xFFFFFFFF) & 4294967292;
$t4 = $l3; if ($t4 + 4 > $__hbN) __oob($t4);
$t5 = ($l4 < (unpack('V', $__hbM, $t4)[1]));
if ($t5) { break 1; }
$t6 = $l3 + 16; $t7 = $l4; if ($t6 + 4 > $__hbN) __oob($t6);
$__hbM[$t6] = chr($t7 & 255); $__hbM[$t6 + 1] = chr(($t7 >> 8) & 255); $__hbM[$t6 + 2] = chr(($t7 >> 16) & 255); $__hbM[$t6 + 3] = chr(($t7 >> 24) & 255);
break 2;
} while (false);
$t8 = f2853($l0, 4, 20);
$l4 = $t8;
$t9 = $l4;
if ($t9) { break 1; }
f2855();
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t10 = $l4 + 8; $t11 = 0; if ($t10 + 1 > $__hbN) __oob($t10);
$__hbM[$t10] = chr($t11 & 255);
$t12 = $l4; $t13 = 0; if ($t12 + 8 > $__hbN) __oob($t12);
__st64($__hbM, $t12, $t13);
$t14 = $l4 + 16; $t15 = 4294967295; if ($t14 + 4 > $__hbN) __oob($t14);
$__hbM[$t14] = chr($t15 & 255); $__hbM[$t14 + 1] = chr(($t15 >> 8) & 255); $__hbM[$t14 + 2] = chr(($t15 >> 16) & 255); $__hbM[$t14 + 3] = chr(($t15 >> 24) & 255);
$t16 = $l4 + 12; $t17 = $l2; if ($t16 + 4 > $__hbN) __oob($t16);
$__hbM[$t16] = chr($t17 & 255); $__hbM[$t16 + 1] = chr(($t17 >> 8) & 255); $__hbM[$t16 + 2] = chr(($t17 >> 16) & 255); $__hbM[$t16 + 3] = chr(($t17 >> 24) & 255);
$__hbG0 = ($l1 + 16) & 0xFFFFFFFF;
return $l4;
}

function f2573($l0, $l1) {
global $__hbM, $__hbN;
$t0 = f2569($l1);
$t1 = $l0 + 4; $t2 = $t0; if ($t1 + 4 > $__hbN) __oob($t1);
$__hbM[$t1] = chr($t2 & 255); $__hbM[$t1 + 1] = chr(($t2 >> 8) & 255); $__hbM[$t1 + 2] = chr(($t2 >> 16) & 255); $__hbM[$t1 + 3] = chr(($t2 >> 24) & 255);
$t3 = $l0; $t4 = 0; if ($t3 + 1 > $__hbN) __oob($t3);
$__hbM[$t3] = chr($t4 & 255);
}

function f2574($l0, $l1) {
global $__hbM, $__hbN;
$t0 = $l0 + 16; $t1 = -4294967296; if ($t0 + 8 > $__hbN) __oob($t0);
__st64($__hbM, $t0, $t1);
$t2 = $l0 + 8; $t3 = 1; if ($t2 + 8 > $__hbN) __oob($t2);
__st64($__hbM, $t2, $t3);
$t4 = $l0; $t5 = 0; if ($t4 + 8 > $__hbN) __oob($t4);
__st64($__hbM, $t4, $t5);
}

function f2575($l0, $l1) {
global $__hbM, $__hbN;
$t0 = f2569($l1);
$t1 = $l0 + 4; $t2 = $t0; if ($t1 + 4 > $__hbN) __oob($t1);
$__hbM[$t1] = chr($t2 & 255); $__hbM[$t1 + 1] = chr(($t2 >> 8) & 255); $__hbM[$t1 + 2] = chr(($t2 >> 16) & 255); $__hbM[$t1 + 3] = chr(($t2 >> 24) & 255);
$t3 = $l0; $t4 = 1; if ($t3 + 1 > $__hbN) __oob($t3);
$__hbM[$t3] = chr($t4 & 255);
}

function f2576($l0, $l1) {
global $__hbM, $__hbN;
$l2 = 0;
$l3 = 0;
do {
do {
$t0 = $l1 + 8; if ($t0 + 4 > $__hbN) __oob($t0);
$l2 = unpack('V', $__hbM, $t0)[1];
$t1 = $l2 + 16; if ($t1 + 4 > $__hbN) __oob($t1);
$l3 = unpack('V', $__hbM, $t1)[1];
$t2 = ($l3 < 12);
if ($t2) { break 1; }
$l3 = (($l3 + 4294967284) & 0xFFFFFFFF) & 4294967292;
$t3 = $l2; if ($t3 + 4 > $__hbN) __oob($t3);
$t4 = ($l3 < (unpack('V', $__hbM, $t3)[1]));
if ($t4) { break 1; }
$t5 = $l2 + 16; $t6 = $l3; if ($t5 + 4 > $__hbN) __oob($t5);
$__hbM[$t5] = chr($t6 & 255); $__hbM[$t5 + 1] = chr(($t6 >> 8) & 255); $__hbM[$t5 + 2] = chr(($t6 >> 16) & 255); $__hbM[$t5 + 3] = chr(($t6 >> 24) & 255);
break 2;
} while (false);
$t7 = f2853($l1, 4, 12);
$l3 = $t7;
$t8 = $l3;
if ($t8) { break 1; }
f2855();
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t9 = $l3 + 8; $t10 = 4294967295; if ($t9 + 4 > $__hbN) __oob($t9);
$__hbM[$t9] = chr($t10 & 255); $__hbM[$t9 + 1] = chr(($t10 >> 8) & 255); $__hbM[$t9 + 2] = chr(($t10 >> 16) & 255); $__hbM[$t9 + 3] = chr(($t10 >> 24) & 255);
$t11 = $l3; $t12 = 0; if ($t11 + 8 > $__hbN) __oob($t11);
__st64($__hbM, $t11, $t12);
$t13 = $l0 + 4; $t14 = $l3; if ($t13 + 4 > $__hbN) __oob($t13);
$__hbM[$t13] = chr($t14 & 255); $__hbM[$t13 + 1] = chr(($t14 >> 8) & 255); $__hbM[$t13 + 2] = chr(($t14 >> 16) & 255); $__hbM[$t13 + 3] = chr(($t14 >> 24) & 255);
$t15 = $l0; $t16 = 3; if ($t15 + 1 > $__hbN) __oob($t15);
$__hbM[$t15] = chr($t16 & 255);
}

function f2577($l0, $l1) {
global $__hbM, $__hbN;
$t0 = $l1 + 4; if ($t0 + 4 > $__hbN) __oob($t0);
$t1 = (unpack('V', $__hbM, $t0)[1]); if ($t1 + 8 > $__hbN) __oob($t1);
$t2 = $l0; $t3 = unpack('P', $__hbM, $t1)[1]; if ($t2 + 8 > $__hbN) __oob($t2);
__st64($__hbM, $t2, $t3);
}

function f2578($l0, $l1) {
global $__hbM, $__hbN;
$t0 = f2571($l1);
$t1 = $l0 + 4; $t2 = $t0; if ($t1 + 4 > $__hbN) __oob($t1);
$__hbM[$t1] = chr($t2 & 255); $__hbM[$t1 + 1] = chr(($t2 >> 8) & 255); $__hbM[$t1 + 2] = chr(($t2 >> 16) & 255); $__hbM[$t1 + 3] = chr(($t2 >> 24) & 255);
$t3 = $l0; $t4 = 0; if ($t3 + 1 > $__hbN) __oob($t3);
$__hbM[$t3] = chr($t4 & 255);
}

function f2579($l0, $l1) {
global $__hbM, $__hbN;
$l2 = 0;
$l3 = 0;
do {
do {
$t0 = $l1 + 8; if ($t0 + 4 > $__hbN) __oob($t0);
$l2 = unpack('V', $__hbM, $t0)[1];
$t1 = $l2 + 16; if ($t1 + 4 > $__hbN) __oob($t1);
$l3 = unpack('V', $__hbM, $t1)[1];
$t2 = ($l3 < 32);
if ($t2) { break 1; }
$l3 = (($l3 + 4294967264) & 0xFFFFFFFF) & 4294967292;
$t3 = $l2; if ($t3 + 4 > $__hbN) __oob($t3);
$t4 = ($l3 < (unpack('V', $__hbM, $t3)[1]));
if ($t4) { break 1; }
$t5 = $l2 + 16; $t6 = $l3; if ($t5 + 4 > $__hbN) __oob($t5);
$__hbM[$t5] = chr($t6 & 255); $__hbM[$t5 + 1] = chr(($t6 >> 8) & 255); $__hbM[$t5 + 2] = chr(($t6 >> 16) & 255); $__hbM[$t5 + 3] = chr(($t6 >> 24) & 255);
break 2;
} while (false);
$t7 = f2853($l1, 4, 32);
$l3 = $t7;
$t8 = $l3;
if ($t8) { break 1; }
f2855();
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t9 = $l3 + 24; $t10 = 4294967295; if ($t9 + 8 > $__hbN) __oob($t9);
__st64($__hbM, $t9, $t10);
$t11 = $l3 + 20; $t12 = $l1; if ($t11 + 4 > $__hbN) __oob($t11);
$__hbM[$t11] = chr($t12 & 255); $__hbM[$t11 + 1] = chr(($t12 >> 8) & 255); $__hbM[$t11 + 2] = chr(($t12 >> 16) & 255); $__hbM[$t11 + 3] = chr(($t12 >> 24) & 255);
$t13 = $l3 + 16; $t14 = 0; if ($t13 + 4 > $__hbN) __oob($t13);
$__hbM[$t13] = chr($t14 & 255); $__hbM[$t13 + 1] = chr(($t14 >> 8) & 255); $__hbM[$t13 + 2] = chr(($t14 >> 16) & 255); $__hbM[$t13 + 3] = chr(($t14 >> 24) & 255);
$t15 = $l3 + 8; $t16 = 4; if ($t15 + 8 > $__hbN) __oob($t15);
__st64($__hbM, $t15, $t16);
$t17 = $l3; $t18 = 0; if ($t17 + 8 > $__hbN) __oob($t17);
__st64($__hbM, $t17, $t18);
$t19 = $l0 + 4; $t20 = $l3; if ($t19 + 4 > $__hbN) __oob($t19);
$__hbM[$t19] = chr($t20 & 255); $__hbM[$t19 + 1] = chr(($t20 >> 8) & 255); $__hbM[$t19 + 2] = chr(($t20 >> 16) & 255); $__hbM[$t19 + 3] = chr(($t20 >> 24) & 255);
$t21 = $l0; $t22 = 0; if ($t21 + 1 > $__hbN) __oob($t21);
$__hbM[$t21] = chr($t22 & 255);
}

function f2580($l0, $l1) {
global $__hbM, $__hbN;
$t0 = $l1 + 4; if ($t0 + 8 > $__hbN) __oob($t0);
$t1 = $l0; $t2 = unpack('P', $__hbM, $t0)[1]; if ($t1 + 8 > $__hbN) __oob($t1);
__st64($__hbM, $t1, $t2);
}

function f2581($l0) {
return ($l0 + 4) & 0xFFFFFFFF;
}

function f2582($l0, $l1) {
global $__hbM, $__hbN;
$t0 = $l0; $t1 = 0; if ($t0 + 8 > $__hbN) __oob($t0);
__st64($__hbM, $t0, $t1);
$t2 = $l0 + 12; $t3 = 0; if ($t2 + 8 > $__hbN) __oob($t2);
__st64($__hbM, $t2, $t3);
$t4 = $l0 + 8; $t5 = 0; if ($t4 + 1 > $__hbN) __oob($t4);
$__hbM[$t4] = chr($t5 & 255);
$t6 = $l0 + 76; $t7 = 4294967295; if ($t6 + 4 > $__hbN) __oob($t6);
$__hbM[$t6] = chr($t7 & 255); $__hbM[$t6 + 1] = chr(($t7 >> 8) & 255); $__hbM[$t6 + 2] = chr(($t7 >> 16) & 255); $__hbM[$t6 + 3] = chr(($t7 >> 24) & 255);
$t8 = $l0 + 72; $t9 = 0; if ($t8 + 1 > $__hbN) __oob($t8);
$__hbM[$t8] = chr($t9 & 255);
$t10 = $l0 + 68; $t11 = 4294967295; if ($t10 + 4 > $__hbN) __oob($t10);
$__hbM[$t10] = chr($t11 & 255); $__hbM[$t10 + 1] = chr(($t11 >> 8) & 255); $__hbM[$t10 + 2] = chr(($t11 >> 16) & 255); $__hbM[$t10 + 3] = chr(($t11 >> 24) & 255);
$t12 = $l0 + 60; $t13 = 0; if ($t12 + 4 > $__hbN) __oob($t12);
$__hbM[$t12] = chr($t13 & 255); $__hbM[$t12 + 1] = chr(($t13 >> 8) & 255); $__hbM[$t12 + 2] = chr(($t13 >> 16) & 255); $__hbM[$t12 + 3] = chr(($t13 >> 24) & 255);
$t14 = $l0 + 52; $t15 = 1; if ($t14 + 8 > $__hbN) __oob($t14);
__st64($__hbM, $t14, $t15);
$t16 = $l0 + 44; $t17 = 0; if ($t16 + 8 > $__hbN) __oob($t16);
__st64($__hbM, $t16, $t17);
$t18 = $l0 + 28; $t19 = -4294967296; if ($t18 + 8 > $__hbN) __oob($t18);
__st64($__hbM, $t18, $t19);
$t20 = $l0 + 20; $t21 = 1; if ($t20 + 8 > $__hbN) __oob($t20);
__st64($__hbM, $t20, $t21);
}

function f2583($l0, $l1) {
global $__hbM, $__hbN;
$t0 = $l0 + 24; $t1 = 0; if ($t0 + 4 > $__hbN) __oob($t0);
$__hbM[$t0] = chr($t1 & 255); $__hbM[$t0 + 1] = chr(($t1 >> 8) & 255); $__hbM[$t0 + 2] = chr(($t1 >> 16) & 255); $__hbM[$t0 + 3] = chr(($t1 >> 24) & 255);
$t2 = $l0 + 16; $t3 = -4294967296; if ($t2 + 8 > $__hbN) __oob($t2);
__st64($__hbM, $t2, $t3);
$t4 = $l0 + 8; $t5 = 1; if ($t4 + 8 > $__hbN) __oob($t4);
__st64($__hbM, $t4, $t5);
$t6 = $l0; $t7 = 0; if ($t6 + 8 > $__hbN) __oob($t6);
__st64($__hbM, $t6, $t7);
}

function f2584($l0, $l1) {
global $__hbM, $__hbN;
$t0 = $l0 + 32; $t1 = 4294967295; if ($t0 + 4 > $__hbN) __oob($t0);
$__hbM[$t0] = chr($t1 & 255); $__hbM[$t0 + 1] = chr(($t1 >> 8) & 255); $__hbM[$t0 + 2] = chr(($t1 >> 16) & 255); $__hbM[$t0 + 3] = chr(($t1 >> 24) & 255);
$t2 = $l0 + 28; $t3 = $l1; if ($t2 + 4 > $__hbN) __oob($t2);
$__hbM[$t2] = chr($t3 & 255); $__hbM[$t2 + 1] = chr(($t3 >> 8) & 255); $__hbM[$t2 + 2] = chr(($t3 >> 16) & 255); $__hbM[$t2 + 3] = chr(($t3 >> 24) & 255);
$t4 = $l0 + 24; $t5 = 0; if ($t4 + 4 > $__hbN) __oob($t4);
$__hbM[$t4] = chr($t5 & 255); $__hbM[$t4 + 1] = chr(($t5 >> 8) & 255); $__hbM[$t4 + 2] = chr(($t5 >> 16) & 255); $__hbM[$t4 + 3] = chr(($t5 >> 24) & 255);
$t6 = $l0 + 16; $t7 = 4; if ($t6 + 8 > $__hbN) __oob($t6);
__st64($__hbM, $t6, $t7);
$t8 = $l0 + 8; $t9 = 255; if ($t8 + 1 > $__hbN) __oob($t8);
$__hbM[$t8] = chr($t9 & 255);
$t10 = $l0; $t11 = 0; if ($t10 + 8 > $__hbN) __oob($t10);
__st64($__hbM, $t10, $t11);
}

function f2585($l0, $l1) {
global $__hbM, $__hbN;
$l2 = 0;
$l3 = 0;
do {
do {
$t0 = $l1 + 8; if ($t0 + 4 > $__hbN) __oob($t0);
$l2 = unpack('V', $__hbM, $t0)[1];
$t1 = $l2 + 16; if ($t1 + 4 > $__hbN) __oob($t1);
$l3 = unpack('V', $__hbM, $t1)[1];
$t2 = ($l3 < 28);
if ($t2) { break 1; }
$l3 = (($l3 + 4294967268) & 0xFFFFFFFF) & 4294967292;
$t3 = $l2; if ($t3 + 4 > $__hbN) __oob($t3);
$t4 = ($l3 < (unpack('V', $__hbM, $t3)[1]));
if ($t4) { break 1; }
$t5 = $l2 + 16; $t6 = $l3; if ($t5 + 4 > $__hbN) __oob($t5);
$__hbM[$t5] = chr($t6 & 255); $__hbM[$t5 + 1] = chr(($t6 >> 8) & 255); $__hbM[$t5 + 2] = chr(($t6 >> 16) & 255); $__hbM[$t5 + 3] = chr(($t6 >> 24) & 255);
break 2;
} while (false);
$t7 = f2853($l1, 4, 28);
$l3 = $t7;
$t8 = $l3;
if ($t8) { break 1; }
f2855();
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t9 = $l3 + 24; $t10 = 0; if ($t9 + 4 > $__hbN) __oob($t9);
$__hbM[$t9] = chr($t10 & 255); $__hbM[$t9 + 1] = chr(($t10 >> 8) & 255); $__hbM[$t9 + 2] = chr(($t10 >> 16) & 255); $__hbM[$t9 + 3] = chr(($t10 >> 24) & 255);
$t11 = $l3 + 16; $t12 = -4294967296; if ($t11 + 8 > $__hbN) __oob($t11);
__st64($__hbM, $t11, $t12);
$t13 = $l3 + 8; $t14 = 1; if ($t13 + 8 > $__hbN) __oob($t13);
__st64($__hbM, $t13, $t14);
$t15 = $l3; $t16 = 0; if ($t15 + 8 > $__hbN) __oob($t15);
__st64($__hbM, $t15, $t16);
$t17 = $l0 + 4; $t18 = $l3; if ($t17 + 4 > $__hbN) __oob($t17);
$__hbM[$t17] = chr($t18 & 255); $__hbM[$t17 + 1] = chr(($t18 >> 8) & 255); $__hbM[$t17 + 2] = chr(($t18 >> 16) & 255); $__hbM[$t17 + 3] = chr(($t18 >> 24) & 255);
$t19 = $l0; $t20 = 0; if ($t19 + 1 > $__hbN) __oob($t19);
$__hbM[$t19] = chr($t20 & 255);
}

function f2586($l0, $l1) {
global $__hbM, $__hbN;
$t0 = $l0 + 8; $t1 = 4294967295; if ($t0 + 4 > $__hbN) __oob($t0);
$__hbM[$t0] = chr($t1 & 255); $__hbM[$t0 + 1] = chr(($t1 >> 8) & 255); $__hbM[$t0 + 2] = chr(($t1 >> 16) & 255); $__hbM[$t0 + 3] = chr(($t1 >> 24) & 255);
$t2 = $l0; $t3 = 0; if ($t2 + 8 > $__hbN) __oob($t2);
__st64($__hbM, $t2, $t3);
}

function f2587($l0, $l1) {
global $__hbM, $__hbN;
$t0 = $l0 + 24; $t1 = -4294967296; if ($t0 + 8 > $__hbN) __oob($t0);
__st64($__hbM, $t0, $t1);
$t2 = $l0 + 20; $t3 = $l1; if ($t2 + 4 > $__hbN) __oob($t2);
$__hbM[$t2] = chr($t3 & 255); $__hbM[$t2 + 1] = chr(($t3 >> 8) & 255); $__hbM[$t2 + 2] = chr(($t3 >> 16) & 255); $__hbM[$t2 + 3] = chr(($t3 >> 24) & 255);
$t4 = $l0 + 16; $t5 = 0; if ($t4 + 4 > $__hbN) __oob($t4);
$__hbM[$t4] = chr($t5 & 255); $__hbM[$t4 + 1] = chr(($t5 >> 8) & 255); $__hbM[$t4 + 2] = chr(($t5 >> 16) & 255); $__hbM[$t4 + 3] = chr(($t5 >> 24) & 255);
$t6 = $l0 + 8; $t7 = 4; if ($t6 + 8 > $__hbN) __oob($t6);
__st64($__hbM, $t6, $t7);
$t8 = $l0; $t9 = 0; if ($t8 + 8 > $__hbN) __oob($t8);
__st64($__hbM, $t8, $t9);
}

function f2588($l0, $l1) {
global $__hbM, $__hbN;
global $__hbG0;
$l2 = 0;
$l3 = 0;
$l2 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l2;
f2575(($l2 + 8) & 0xFFFFFFFF, $l1);
$t0 = $l2 + 12; if ($t0 + 4 > $__hbN) __oob($t0);
$l3 = unpack('V', $__hbM, $t0)[1];
f2585($l2, $l1);
$t1 = $l2 + 4; if ($t1 + 4 > $__hbN) __oob($t1);
$l1 = unpack('V', $__hbM, $t1)[1];
$t2 = $l0 + 28; $t3 = 0; if ($t2 + 2 > $__hbN) __oob($t2);
$__hbM[$t2] = chr($t3 & 255); $__hbM[$t2 + 1] = chr(($t3 >> 8) & 255);
$t4 = $l0 + 24; $t5 = 4294967295; if ($t4 + 4 > $__hbN) __oob($t4);
$__hbM[$t4] = chr($t5 & 255); $__hbM[$t4 + 1] = chr(($t5 >> 8) & 255); $__hbM[$t4 + 2] = chr(($t5 >> 16) & 255); $__hbM[$t4 + 3] = chr(($t5 >> 24) & 255);
$t6 = $l0 + 20; $t7 = $l1; if ($t6 + 4 > $__hbN) __oob($t6);
$__hbM[$t6] = chr($t7 & 255); $__hbM[$t6 + 1] = chr(($t7 >> 8) & 255); $__hbM[$t6 + 2] = chr(($t7 >> 16) & 255); $__hbM[$t6 + 3] = chr(($t7 >> 24) & 255);
$t8 = $l0 + 16; $t9 = 0; if ($t8 + 1 > $__hbN) __oob($t8);
$__hbM[$t8] = chr($t9 & 255);
$t10 = $l0 + 12; $t11 = $l3; if ($t10 + 4 > $__hbN) __oob($t10);
$__hbM[$t10] = chr($t11 & 255); $__hbM[$t10 + 1] = chr(($t11 >> 8) & 255); $__hbM[$t10 + 2] = chr(($t11 >> 16) & 255); $__hbM[$t10 + 3] = chr(($t11 >> 24) & 255);
$t12 = $l0 + 8; $t13 = 1; if ($t12 + 1 > $__hbN) __oob($t12);
$__hbM[$t12] = chr($t13 & 255);
$t14 = $l0; $t15 = 0; if ($t14 + 8 > $__hbN) __oob($t14);
__st64($__hbM, $t14, $t15);
$__hbG0 = ($l2 + 16) & 0xFFFFFFFF;
}

function f2589($l0, $l1) {
global $__hbM, $__hbN;
$t0 = f2570($l1);
$l1 = $t0;
$t1 = $l0 + 60; $t2 = 0; if ($t1 + 8 > $__hbN) __oob($t1);
__st64($__hbM, $t1, $t2);
$t3 = $l0 + 56; $t4 = 4294967295; if ($t3 + 4 > $__hbN) __oob($t3);
$__hbM[$t3] = chr($t4 & 255); $__hbM[$t3 + 1] = chr(($t4 >> 8) & 255); $__hbM[$t3 + 2] = chr(($t4 >> 16) & 255); $__hbM[$t3 + 3] = chr(($t4 >> 24) & 255);
$t5 = $l0 + 48; $t6 = 0; if ($t5 + 8 > $__hbN) __oob($t5);
__st64($__hbM, $t5, $t6);
$t7 = $l0 + 44; $t8 = $l1; if ($t7 + 4 > $__hbN) __oob($t7);
$__hbM[$t7] = chr($t8 & 255); $__hbM[$t7 + 1] = chr(($t8 >> 8) & 255); $__hbM[$t7 + 2] = chr(($t8 >> 16) & 255); $__hbM[$t7 + 3] = chr(($t8 >> 24) & 255);
$t9 = $l0 + 36; $t10 = 0; if ($t9 + 8 > $__hbN) __oob($t9);
__st64($__hbM, $t9, $t10);
$t11 = $l0 + 16; $t12 = 0; if ($t11 + 4 > $__hbN) __oob($t11);
$__hbM[$t11] = chr($t12 & 255); $__hbM[$t11 + 1] = chr(($t12 >> 8) & 255); $__hbM[$t11 + 2] = chr(($t12 >> 16) & 255); $__hbM[$t11 + 3] = chr(($t12 >> 24) & 255);
$t13 = $l0; $t14 = 0; if ($t13 + 8 > $__hbN) __oob($t13);
__st64($__hbM, $t13, $t14);
$t15 = $l0 + 68; $t16 = 0; if ($t15 + 2 > $__hbN) __oob($t15);
$__hbM[$t15] = chr($t16 & 255); $__hbM[$t15 + 1] = chr(($t16 >> 8) & 255);
}

function f2590($l0, $l1) {
global $__hbM, $__hbN;
$t0 = $l0 + 24; $t1 = 4294967295; if ($t0 + 4 > $__hbN) __oob($t0);
$__hbM[$t0] = chr($t1 & 255); $__hbM[$t0 + 1] = chr(($t1 >> 8) & 255); $__hbM[$t0 + 2] = chr(($t1 >> 16) & 255); $__hbM[$t0 + 3] = chr(($t1 >> 24) & 255);
$t2 = $l0 + 20; $t3 = $l1; if ($t2 + 4 > $__hbN) __oob($t2);
$__hbM[$t2] = chr($t3 & 255); $__hbM[$t2 + 1] = chr(($t3 >> 8) & 255); $__hbM[$t2 + 2] = chr(($t3 >> 16) & 255); $__hbM[$t2 + 3] = chr(($t3 >> 24) & 255);
$t4 = $l0 + 16; $t5 = 0; if ($t4 + 4 > $__hbN) __oob($t4);
$__hbM[$t4] = chr($t5 & 255); $__hbM[$t4 + 1] = chr(($t5 >> 8) & 255); $__hbM[$t4 + 2] = chr(($t5 >> 16) & 255); $__hbM[$t4 + 3] = chr(($t5 >> 24) & 255);
$t6 = $l0 + 8; $t7 = 4; if ($t6 + 8 > $__hbN) __oob($t6);
__st64($__hbM, $t6, $t7);
$t8 = $l0; $t9 = 0; if ($t8 + 8 > $__hbN) __oob($t8);
__st64($__hbM, $t8, $t9);
}

function f2591($l0, $l1) {
global $__hbM, $__hbN;
$t0 = $l0 + 12; $t1 = 0; if ($t0 + 1 > $__hbN) __oob($t0);
$__hbM[$t0] = chr($t1 & 255);
$t2 = $l0 + 8; $t3 = 4294967295; if ($t2 + 4 > $__hbN) __oob($t2);
$__hbM[$t2] = chr($t3 & 255); $__hbM[$t2 + 1] = chr(($t3 >> 8) & 255); $__hbM[$t2 + 2] = chr(($t3 >> 16) & 255); $__hbM[$t2 + 3] = chr(($t3 >> 24) & 255);
$t4 = $l0; $t5 = 0; if ($t4 + 8 > $__hbN) __oob($t4);
__st64($__hbM, $t4, $t5);
}

function f2592($l0, $l1) {
global $__hbM, $__hbN;
$t0 = $l0 + 28; $t1 = 0; if ($t0 + 1 > $__hbN) __oob($t0);
$__hbM[$t0] = chr($t1 & 255);
$t2 = $l0 + 24; $t3 = 4294967295; if ($t2 + 4 > $__hbN) __oob($t2);
$__hbM[$t2] = chr($t3 & 255); $__hbM[$t2 + 1] = chr(($t3 >> 8) & 255); $__hbM[$t2 + 2] = chr(($t3 >> 16) & 255); $__hbM[$t2 + 3] = chr(($t3 >> 24) & 255);
$t4 = $l0 + 16; $t5 = 0; if ($t4 + 4 > $__hbN) __oob($t4);
$__hbM[$t4] = chr($t5 & 255); $__hbM[$t4 + 1] = chr(($t5 >> 8) & 255); $__hbM[$t4 + 2] = chr(($t5 >> 16) & 255); $__hbM[$t4 + 3] = chr(($t5 >> 24) & 255);
$t6 = $l0 + 8; $t7 = 1; if ($t6 + 8 > $__hbN) __oob($t6);
__st64($__hbM, $t6, $t7);
$t8 = $l0; $t9 = 0; if ($t8 + 8 > $__hbN) __oob($t8);
__st64($__hbM, $t8, $t9);
}

function f2593($l0, $l1) {
global $__hbM, $__hbN;
$t0 = $l0 + 20; $t1 = 0; if ($t0 + 1 > $__hbN) __oob($t0);
$__hbM[$t0] = chr($t1 & 255);
$t2 = $l0 + 12; $t3 = 0; if ($t2 + 8 > $__hbN) __oob($t2);
__st64($__hbM, $t2, $t3);
$t4 = $l0 + 32; $t5 = 4294967295; if ($t4 + 4 > $__hbN) __oob($t4);
$__hbM[$t4] = chr($t5 & 255); $__hbM[$t4 + 1] = chr(($t5 >> 8) & 255); $__hbM[$t4 + 2] = chr(($t5 >> 16) & 255); $__hbM[$t4 + 3] = chr(($t5 >> 24) & 255);
$t6 = $l0 + 24; $t7 = 0; if ($t6 + 4 > $__hbN) __oob($t6);
$__hbM[$t6] = chr($t7 & 255); $__hbM[$t6 + 1] = chr(($t7 >> 8) & 255); $__hbM[$t6 + 2] = chr(($t7 >> 16) & 255); $__hbM[$t6 + 3] = chr(($t7 >> 24) & 255);
$t8 = $l0 + 8; $t9 = 1; if ($t8 + 4 > $__hbN) __oob($t8);
$__hbM[$t8] = chr($t9 & 255); $__hbM[$t8 + 1] = chr(($t9 >> 8) & 255); $__hbM[$t8 + 2] = chr(($t9 >> 16) & 255); $__hbM[$t8 + 3] = chr(($t9 >> 24) & 255);
$t10 = $l0; $t11 = 0; if ($t10 + 8 > $__hbN) __oob($t10);
__st64($__hbM, $t10, $t11);
}

function f2594($l0, $l1) {
global $__hbM, $__hbN;
$t0 = f2568($l1);
$t1 = $l0 + 4; $t2 = $t0; if ($t1 + 4 > $__hbN) __oob($t1);
$__hbM[$t1] = chr($t2 & 255); $__hbM[$t1 + 1] = chr(($t2 >> 8) & 255); $__hbM[$t1 + 2] = chr(($t2 >> 16) & 255); $__hbM[$t1 + 3] = chr(($t2 >> 24) & 255);
$t3 = $l0; $t4 = 0; if ($t3 + 1 > $__hbN) __oob($t3);
$__hbM[$t3] = chr($t4 & 255);
}

function f2595($l0, $l1) {
global $__hbM, $__hbN;
global $__hbG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l2 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l2;
f2596(($l2 + 8) & 0xFFFFFFFF, $l1);
$t0 = $l2 + 12; if ($t0 + 4 > $__hbN) __oob($t0);
$l3 = unpack('V', $__hbM, $t0)[1];
do {
do {
$t1 = $l1 + 8; if ($t1 + 4 > $__hbN) __oob($t1);
$l4 = unpack('V', $__hbM, $t1)[1];
$t2 = $l4 + 16; if ($t2 + 4 > $__hbN) __oob($t2);
$l5 = unpack('V', $__hbM, $t2)[1];
$t3 = ($l5 < 40);
if ($t3) { break 1; }
$l5 = (($l5 + 4294967256) & 0xFFFFFFFF) & 4294967292;
$t4 = $l4; if ($t4 + 4 > $__hbN) __oob($t4);
$t5 = ($l5 < (unpack('V', $__hbM, $t4)[1]));
if ($t5) { break 1; }
$t6 = $l4 + 16; $t7 = $l5; if ($t6 + 4 > $__hbN) __oob($t6);
$__hbM[$t6] = chr($t7 & 255); $__hbM[$t6 + 1] = chr(($t7 >> 8) & 255); $__hbM[$t6 + 2] = chr(($t7 >> 16) & 255); $__hbM[$t6 + 3] = chr(($t7 >> 24) & 255);
break 2;
} while (false);
$t8 = f2853($l1, 4, 40);
$l5 = $t8;
$t9 = $l5;
if ($t9) { break 1; }
f2855();
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t10 = $l5 + 36; $t11 = 4294967295; if ($t10 + 4 > $__hbN) __oob($t10);
$__hbM[$t10] = chr($t11 & 255); $__hbM[$t10 + 1] = chr(($t11 >> 8) & 255); $__hbM[$t10 + 2] = chr(($t11 >> 16) & 255); $__hbM[$t10 + 3] = chr(($t11 >> 24) & 255);
$t12 = $l5 + 32; $t13 = $l1; if ($t12 + 4 > $__hbN) __oob($t12);
$__hbM[$t12] = chr($t13 & 255); $__hbM[$t12 + 1] = chr(($t13 >> 8) & 255); $__hbM[$t12 + 2] = chr(($t13 >> 16) & 255); $__hbM[$t12 + 3] = chr(($t13 >> 24) & 255);
$t14 = $l5 + 24; $t15 = 0; if ($t14 + 8 > $__hbN) __oob($t14);
__st64($__hbM, $t14, $t15);
$t16 = $l5 + 16; $t17 = 17179869184; if ($t16 + 8 > $__hbN) __oob($t16);
__st64($__hbM, $t16, $t17);
$t18 = $l5 + 8; $t19 = 4; if ($t18 + 1 > $__hbN) __oob($t18);
$__hbM[$t18] = chr($t19 & 255);
$t20 = $l5; $t21 = 0; if ($t20 + 8 > $__hbN) __oob($t20);
__st64($__hbM, $t20, $t21);
$t22 = $l0 + 28; $t23 = -4294967296; if ($t22 + 8 > $__hbN) __oob($t22);
__st64($__hbM, $t22, $t23);
$t24 = $l0 + 24; $t25 = $l1; if ($t24 + 4 > $__hbN) __oob($t24);
$__hbM[$t24] = chr($t25 & 255); $__hbM[$t24 + 1] = chr(($t25 >> 8) & 255); $__hbM[$t24 + 2] = chr(($t25 >> 16) & 255); $__hbM[$t24 + 3] = chr(($t25 >> 24) & 255);
$t26 = $l0 + 20; $t27 = 0; if ($t26 + 4 > $__hbN) __oob($t26);
$__hbM[$t26] = chr($t27 & 255); $__hbM[$t26 + 1] = chr(($t27 >> 8) & 255); $__hbM[$t26 + 2] = chr(($t27 >> 16) & 255); $__hbM[$t26 + 3] = chr(($t27 >> 24) & 255);
$t28 = $l0 + 12; $t29 = 4; if ($t28 + 8 > $__hbN) __oob($t28);
__st64($__hbM, $t28, $t29);
$t30 = $l0 + 8; $t31 = $l5; if ($t30 + 4 > $__hbN) __oob($t30);
$__hbM[$t30] = chr($t31 & 255); $__hbM[$t30 + 1] = chr(($t31 >> 8) & 255); $__hbM[$t30 + 2] = chr(($t31 >> 16) & 255); $__hbM[$t30 + 3] = chr(($t31 >> 24) & 255);
$t32 = $l0; $t33 = 0; if ($t32 + 8 > $__hbN) __oob($t32);
__st64($__hbM, $t32, $t33);
$t34 = $l5 + 12; $t35 = $l3; if ($t34 + 4 > $__hbN) __oob($t34);
$__hbM[$t34] = chr($t35 & 255); $__hbM[$t34 + 1] = chr(($t35 >> 8) & 255); $__hbM[$t34 + 2] = chr(($t35 >> 16) & 255); $__hbM[$t34 + 3] = chr(($t35 >> 24) & 255);
$__hbG0 = ($l2 + 16) & 0xFFFFFFFF;
}

function f2596($l0, $l1) {
global $__hbM, $__hbN;
$t0 = f2569($l1);
$t1 = $l0 + 4; $t2 = $t0; if ($t1 + 4 > $__hbN) __oob($t1);
$__hbM[$t1] = chr($t2 & 255); $__hbM[$t1 + 1] = chr(($t2 >> 8) & 255); $__hbM[$t1 + 2] = chr(($t2 >> 16) & 255); $__hbM[$t1 + 3] = chr(($t2 >> 24) & 255);
$t3 = $l0; $t4 = 4; if ($t3 + 1 > $__hbN) __oob($t3);
$__hbM[$t3] = chr($t4 & 255);
}

function f2597($l0, $l1) {
global $__hbM, $__hbN;
global $__hbG0;
$l2 = 0;
$l2 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l2;
f2598(($l2 + 8) & 0xFFFFFFFF, $l1);
$t0 = $l2 + 12; if ($t0 + 4 > $__hbN) __oob($t0);
$l1 = unpack('V', $__hbM, $t0)[1];
$t1 = $l0 + 32; $t2 = -1; if ($t1 + 8 > $__hbN) __oob($t1);
__st64($__hbM, $t1, $t2);
$t3 = $l0 + 24; $t4 = 1; if ($t3 + 8 > $__hbN) __oob($t3);
__st64($__hbM, $t3, $t4);
$t5 = $l0 + 16; $t6 = 0; if ($t5 + 8 > $__hbN) __oob($t5);
__st64($__hbM, $t5, $t6);
$t7 = $l0 + 12; $t8 = $l1; if ($t7 + 4 > $__hbN) __oob($t7);
$__hbM[$t7] = chr($t8 & 255); $__hbM[$t7 + 1] = chr(($t8 >> 8) & 255); $__hbM[$t7 + 2] = chr(($t8 >> 16) & 255); $__hbM[$t7 + 3] = chr(($t8 >> 24) & 255);
$t9 = $l0 + 8; $t10 = 2; if ($t9 + 1 > $__hbN) __oob($t9);
$__hbM[$t9] = chr($t10 & 255);
$t11 = $l0; $t12 = 0; if ($t11 + 8 > $__hbN) __oob($t11);
__st64($__hbM, $t11, $t12);
$__hbG0 = ($l2 + 16) & 0xFFFFFFFF;
}

function f2598($l0, $l1) {
global $__hbM, $__hbN;
$t0 = f2569($l1);
$t1 = $l0 + 4; $t2 = $t0; if ($t1 + 4 > $__hbN) __oob($t1);
$__hbM[$t1] = chr($t2 & 255); $__hbM[$t1 + 1] = chr(($t2 >> 8) & 255); $__hbM[$t1 + 2] = chr(($t2 >> 16) & 255); $__hbM[$t1 + 3] = chr(($t2 >> 24) & 255);
$t3 = $l0; $t4 = 2; if ($t3 + 1 > $__hbN) __oob($t3);
$__hbM[$t3] = chr($t4 & 255);
}

function f2599($l0, $l1) {
global $__hbM, $__hbN;
$l2 = 0;
$l3 = 0;
do {
do {
$t0 = $l1 + 8; if ($t0 + 4 > $__hbN) __oob($t0);
$l2 = unpack('V', $__hbM, $t0)[1];
$t1 = $l2 + 16; if ($t1 + 4 > $__hbN) __oob($t1);
$l3 = unpack('V', $__hbM, $t1)[1];
$t2 = ($l3 < 28);
if ($t2) { break 1; }
$l3 = (($l3 + 4294967268) & 0xFFFFFFFF) & 4294967292;
$t3 = $l2; if ($t3 + 4 > $__hbN) __oob($t3);
$t4 = ($l3 < (unpack('V', $__hbM, $t3)[1]));
if ($t4) { break 1; }
$t5 = $l2 + 16; $t6 = $l3; if ($t5 + 4 > $__hbN) __oob($t5);
$__hbM[$t5] = chr($t6 & 255); $__hbM[$t5 + 1] = chr(($t6 >> 8) & 255); $__hbM[$t5 + 2] = chr(($t6 >> 16) & 255); $__hbM[$t5 + 3] = chr(($t6 >> 24) & 255);
break 2;
} while (false);
$t7 = f2853($l1, 4, 28);
$l3 = $t7;
$t8 = $l3;
if ($t8) { break 1; }
f2855();
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t9 = $l3 + 20; $t10 = -1; if ($t9 + 8 > $__hbN) __oob($t9);
__st64($__hbM, $t9, $t10);
$t11 = $l3 + 12; $t12 = 0; if ($t11 + 8 > $__hbN) __oob($t11);
__st64($__hbM, $t11, $t12);
$t13 = $l3 + 8; $t14 = 64; if ($t13 + 1 > $__hbN) __oob($t13);
$__hbM[$t13] = chr($t14 & 255);
$t15 = $l3; $t16 = 0; if ($t15 + 8 > $__hbN) __oob($t15);
__st64($__hbM, $t15, $t16);
$t17 = $l0 + 4; $t18 = $l3; if ($t17 + 4 > $__hbN) __oob($t17);
$__hbM[$t17] = chr($t18 & 255); $__hbM[$t17 + 1] = chr(($t18 >> 8) & 255); $__hbM[$t17 + 2] = chr(($t18 >> 16) & 255); $__hbM[$t17 + 3] = chr(($t18 >> 24) & 255);
$t19 = $l0; $t20 = 1; if ($t19 + 1 > $__hbN) __oob($t19);
$__hbM[$t19] = chr($t20 & 255);
}

function f2600($l0, $l1) {
global $__hbM, $__hbN;
$t0 = $l0 + 16; $t1 = 4294967295; if ($t0 + 4 > $__hbN) __oob($t0);
$__hbM[$t0] = chr($t1 & 255); $__hbM[$t0 + 1] = chr(($t1 >> 8) & 255); $__hbM[$t0 + 2] = chr(($t1 >> 16) & 255); $__hbM[$t0 + 3] = chr(($t1 >> 24) & 255);
$t2 = $l0 + 8; $t3 = 1; if ($t2 + 8 > $__hbN) __oob($t2);
__st64($__hbM, $t2, $t3);
$t4 = $l0; $t5 = 0; if ($t4 + 8 > $__hbN) __oob($t4);
__st64($__hbM, $t4, $t5);
}

function f2601($l0, $l1) {
global $__hbM, $__hbN;
$l2 = 0;
$t0 = f2572($l1);
$l2 = $t0;
$t1 = $l0 + 32; $t2 = 0; if ($t1 + 2 > $__hbN) __oob($t1);
$__hbM[$t1] = chr($t2 & 255); $__hbM[$t1 + 1] = chr(($t2 >> 8) & 255);
$t3 = $l0 + 28; $t4 = 4294967295; if ($t3 + 4 > $__hbN) __oob($t3);
$__hbM[$t3] = chr($t4 & 255); $__hbM[$t3 + 1] = chr(($t4 >> 8) & 255); $__hbM[$t3 + 2] = chr(($t4 >> 16) & 255); $__hbM[$t3 + 3] = chr(($t4 >> 24) & 255);
$t5 = $l0 + 24; $t6 = $l2; if ($t5 + 4 > $__hbN) __oob($t5);
$__hbM[$t5] = chr($t6 & 255); $__hbM[$t5 + 1] = chr(($t6 >> 8) & 255); $__hbM[$t5 + 2] = chr(($t6 >> 16) & 255); $__hbM[$t5 + 3] = chr(($t6 >> 24) & 255);
$t7 = $l0 + 20; $t8 = $l1; if ($t7 + 4 > $__hbN) __oob($t7);
$__hbM[$t7] = chr($t8 & 255); $__hbM[$t7 + 1] = chr(($t8 >> 8) & 255); $__hbM[$t7 + 2] = chr(($t8 >> 16) & 255); $__hbM[$t7 + 3] = chr(($t8 >> 24) & 255);
$t9 = $l0 + 16; $t10 = 0; if ($t9 + 4 > $__hbN) __oob($t9);
$__hbM[$t9] = chr($t10 & 255); $__hbM[$t9 + 1] = chr(($t10 >> 8) & 255); $__hbM[$t9 + 2] = chr(($t10 >> 16) & 255); $__hbM[$t9 + 3] = chr(($t10 >> 24) & 255);
$t11 = $l0 + 8; $t12 = 4; if ($t11 + 8 > $__hbN) __oob($t11);
__st64($__hbM, $t11, $t12);
$t13 = $l0; $t14 = 0; if ($t13 + 8 > $__hbN) __oob($t13);
__st64($__hbM, $t13, $t14);
}

function f2602($l0, $l1) {
global $__hbM, $__hbN;
$t0 = f2572($l1);
$l1 = $t0;
$t1 = $l0 + 20; $t2 = 4294967295; if ($t1 + 4 > $__hbN) __oob($t1);
$__hbM[$t1] = chr($t2 & 255); $__hbM[$t1 + 1] = chr(($t2 >> 8) & 255); $__hbM[$t1 + 2] = chr(($t2 >> 16) & 255); $__hbM[$t1 + 3] = chr(($t2 >> 24) & 255);
$t3 = $l0 + 16; $t4 = $l1; if ($t3 + 4 > $__hbN) __oob($t3);
$__hbM[$t3] = chr($t4 & 255); $__hbM[$t3 + 1] = chr(($t4 >> 8) & 255); $__hbM[$t3 + 2] = chr(($t4 >> 16) & 255); $__hbM[$t3 + 3] = chr(($t4 >> 24) & 255);
$t5 = $l0 + 8; $t6 = 1; if ($t5 + 8 > $__hbN) __oob($t5);
__st64($__hbM, $t5, $t6);
$t7 = $l0; $t8 = 0; if ($t7 + 8 > $__hbN) __oob($t7);
__st64($__hbM, $t7, $t8);
}

function f2603($l0, $l1) {
global $__hbM, $__hbN;
$t0 = $l0 + 12; $t1 = 4294967295; if ($t0 + 4 > $__hbN) __oob($t0);
$__hbM[$t0] = chr($t1 & 255); $__hbM[$t0 + 1] = chr(($t1 >> 8) & 255); $__hbM[$t0 + 2] = chr(($t1 >> 16) & 255); $__hbM[$t0 + 3] = chr(($t1 >> 24) & 255);
$t2 = $l0 + 4; $t3 = 0; if ($t2 + 8 > $__hbN) __oob($t2);
__st64($__hbM, $t2, $t3);
$t4 = $l0; $t5 = 1; if ($t4 + 1 > $__hbN) __oob($t4);
$__hbM[$t4] = chr($t5 & 255);
}

function f2604($l0, $l1) {
global $__hbM, $__hbN;
$t0 = $l1; if ($t0 + 8 > $__hbN) __oob($t0);
$t1 = $l0; $t2 = unpack('P', $__hbM, $t0)[1]; if ($t1 + 8 > $__hbN) __oob($t1);
__st64($__hbM, $t1, $t2);
}

function f2605($l0, $l1) {
global $__hbM, $__hbN;
$l2 = 0;
$l3 = 0;
do {
do {
$t0 = $l1 + 8; if ($t0 + 4 > $__hbN) __oob($t0);
$l2 = unpack('V', $__hbM, $t0)[1];
$t1 = $l2 + 16; if ($t1 + 4 > $__hbN) __oob($t1);
$l3 = unpack('V', $__hbM, $t1)[1];
$t2 = ($l3 < 48);
if ($t2) { break 1; }
$l3 = (($l3 + 4294967248) & 0xFFFFFFFF) & 4294967292;
$t3 = $l2; if ($t3 + 4 > $__hbN) __oob($t3);
$t4 = ($l3 < (unpack('V', $__hbM, $t3)[1]));
if ($t4) { break 1; }
$t5 = $l2 + 16; $t6 = $l3; if ($t5 + 4 > $__hbN) __oob($t5);
$__hbM[$t5] = chr($t6 & 255); $__hbM[$t5 + 1] = chr(($t6 >> 8) & 255); $__hbM[$t5 + 2] = chr(($t6 >> 16) & 255); $__hbM[$t5 + 3] = chr(($t6 >> 24) & 255);
break 2;
} while (false);
$t7 = f2853($l1, 4, 48);
$l3 = $t7;
$t8 = $l3;
if ($t8) { break 1; }
f2855();
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t9 = $l3 + 8; $t10 = 0; if ($t9 + 8 > $__hbN) __oob($t9);
__st64($__hbM, $t9, $t10);
$t11 = $l3; $t12 = 0; if ($t11 + 8 > $__hbN) __oob($t11);
__st64($__hbM, $t11, $t12);
$t13 = $l3 + 44; $t14 = 4294967295; if ($t13 + 4 > $__hbN) __oob($t13);
$__hbM[$t13] = chr($t14 & 255); $__hbM[$t13 + 1] = chr(($t14 >> 8) & 255); $__hbM[$t13 + 2] = chr(($t14 >> 16) & 255); $__hbM[$t13 + 3] = chr(($t14 >> 24) & 255);
$t15 = $l3 + 36; $t16 = 255; if ($t15 + 1 > $__hbN) __oob($t15);
$__hbM[$t15] = chr($t16 & 255);
$t17 = $l3 + 32; $t18 = 0; if ($t17 + 4 > $__hbN) __oob($t17);
$__hbM[$t17] = chr($t18 & 255); $__hbM[$t17 + 1] = chr(($t18 >> 8) & 255); $__hbM[$t17 + 2] = chr(($t18 >> 16) & 255); $__hbM[$t17 + 3] = chr(($t18 >> 24) & 255);
$t19 = $l3 + 24; $t20 = -4294967296; if ($t19 + 8 > $__hbN) __oob($t19);
__st64($__hbM, $t19, $t20);
$t21 = $l3 + 16; $t22 = 1; if ($t21 + 8 > $__hbN) __oob($t21);
__st64($__hbM, $t21, $t22);
$t23 = $l0 + 4; $t24 = $l3; if ($t23 + 4 > $__hbN) __oob($t23);
$__hbM[$t23] = chr($t24 & 255); $__hbM[$t23 + 1] = chr(($t24 >> 8) & 255); $__hbM[$t23 + 2] = chr(($t24 >> 16) & 255); $__hbM[$t23 + 3] = chr(($t24 >> 24) & 255);
$t25 = $l0; $t26 = 0; if ($t25 + 1 > $__hbN) __oob($t25);
$__hbM[$t25] = chr($t26 & 255);
}

function f2606($l0, $l1) {
global $__hbM, $__hbN;
global $__hbG0;
$l2 = 0;
$l3 = 0;
$l2 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l2;
$l3 = ($l0 + 12) & 0xFFFFFFFF;
do {
do {
do {
$t0 = $l0; if ($t0 + 1 > $__hbN) __oob($t0);
$t1 = ord($__hbM[$t0]);
if ($t1 === 0) { break 1; } elseif ($t1 === 1) { break 1; } elseif ($t1 === 2) { break 2; } else { break 1; }
} while (false);
$t2 = f2798($l3, $l1);
$l0 = $t2;
break 2;
} while (false);
$t3 = $l2 + 12; $t4 = 120; if ($t3 + 4 > $__hbN) __oob($t3);
$__hbM[$t3] = chr($t4 & 255); $__hbM[$t3 + 1] = chr(($t4 >> 8) & 255); $__hbM[$t3 + 2] = chr(($t4 >> 16) & 255); $__hbM[$t3 + 3] = chr(($t4 >> 24) & 255);
$t5 = $l2 + 8; $t6 = $l3; if ($t5 + 4 > $__hbN) __oob($t5);
$__hbM[$t5] = chr($t6 & 255); $__hbM[$t5 + 1] = chr(($t6 >> 8) & 255); $__hbM[$t5 + 2] = chr(($t6 >> 16) & 255); $__hbM[$t5 + 3] = chr(($t6 >> 24) & 255);
$t7 = f212($l1, 1064348, ($l2 + 8) & 0xFFFFFFFF);
$l0 = $t7;
} while (false);
$__hbG0 = ($l2 + 16) & 0xFFFFFFFF;
return $l0;
}

function f2607($l0, $l1) {
global $__hbM, $__hbN;
$l2 = 0;
$l3 = 0;
do {
do {
$t0 = $l1 + 8; if ($t0 + 4 > $__hbN) __oob($t0);
$l2 = unpack('V', $__hbM, $t0)[1];
$t1 = $l2 + 16; if ($t1 + 4 > $__hbN) __oob($t1);
$l3 = unpack('V', $__hbM, $t1)[1];
$t2 = ($l3 < 32);
if ($t2) { break 1; }
$l3 = (($l3 + 4294967264) & 0xFFFFFFFF) & 4294967292;
$t3 = $l2; if ($t3 + 4 > $__hbN) __oob($t3);
$t4 = ($l3 < (unpack('V', $__hbM, $t3)[1]));
if ($t4) { break 1; }
$t5 = $l2 + 16; $t6 = $l3; if ($t5 + 4 > $__hbN) __oob($t5);
$__hbM[$t5] = chr($t6 & 255); $__hbM[$t5 + 1] = chr(($t6 >> 8) & 255); $__hbM[$t5 + 2] = chr(($t6 >> 16) & 255); $__hbM[$t5 + 3] = chr(($t6 >> 24) & 255);
break 2;
} while (false);
$t7 = f2853($l1, 4, 32);
$l3 = $t7;
$t8 = $l3;
if ($t8) { break 1; }
f2855();
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t9 = $l3 + 28; $t10 = 0; if ($t9 + 2 > $__hbN) __oob($t9);
$__hbM[$t9] = chr($t10 & 255); $__hbM[$t9 + 1] = chr(($t10 >> 8) & 255);
$t11 = $l3 + 24; $t12 = 4294967295; if ($t11 + 4 > $__hbN) __oob($t11);
$__hbM[$t11] = chr($t12 & 255); $__hbM[$t11 + 1] = chr(($t12 >> 8) & 255); $__hbM[$t11 + 2] = chr(($t12 >> 16) & 255); $__hbM[$t11 + 3] = chr(($t12 >> 24) & 255);
$t13 = $l3 + 20; $t14 = $l1; if ($t13 + 4 > $__hbN) __oob($t13);
$__hbM[$t13] = chr($t14 & 255); $__hbM[$t13 + 1] = chr(($t14 >> 8) & 255); $__hbM[$t13 + 2] = chr(($t14 >> 16) & 255); $__hbM[$t13 + 3] = chr(($t14 >> 24) & 255);
$t15 = $l3 + 16; $t16 = 0; if ($t15 + 4 > $__hbN) __oob($t15);
$__hbM[$t15] = chr($t16 & 255); $__hbM[$t15 + 1] = chr(($t16 >> 8) & 255); $__hbM[$t15 + 2] = chr(($t16 >> 16) & 255); $__hbM[$t15 + 3] = chr(($t16 >> 24) & 255);
$t17 = $l3 + 8; $t18 = 4; if ($t17 + 8 > $__hbN) __oob($t17);
__st64($__hbM, $t17, $t18);
$t19 = $l3; $t20 = 0; if ($t19 + 8 > $__hbN) __oob($t19);
__st64($__hbM, $t19, $t20);
$t21 = $l0 + 4; $t22 = $l3; if ($t21 + 4 > $__hbN) __oob($t21);
$__hbM[$t21] = chr($t22 & 255); $__hbM[$t21 + 1] = chr(($t22 >> 8) & 255); $__hbM[$t21 + 2] = chr(($t22 >> 16) & 255); $__hbM[$t21 + 3] = chr(($t22 >> 24) & 255);
$t23 = $l0; $t24 = 32; if ($t23 + 1 > $__hbN) __oob($t23);
$__hbM[$t23] = chr($t24 & 255);
}

function f2608($l0, $l1) {
f1779($l0, 125);
}

function f2609($l0, $l1) {
f1779($l0, 93);
}

function f2610($l0, $l1) {
global $__hbM, $__hbN;
global $__hbG0;
$l2 = 0;
$l3 = 0;
$l2 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l2;
f2575(($l2 + 8) & 0xFFFFFFFF, $l1);
$t0 = $l2 + 12; if ($t0 + 4 > $__hbN) __oob($t0);
$l3 = unpack('V', $__hbM, $t0)[1];
f2575($l2, $l1);
$t1 = $l2 + 4; if ($t1 + 4 > $__hbN) __oob($t1);
$l1 = unpack('V', $__hbM, $t1)[1];
$t2 = $l0 + 24; $t3 = 4294967295; if ($t2 + 8 > $__hbN) __oob($t2);
__st64($__hbM, $t2, $t3);
$t4 = $l0 + 20; $t5 = $l1; if ($t4 + 4 > $__hbN) __oob($t4);
$__hbM[$t4] = chr($t5 & 255); $__hbM[$t4 + 1] = chr(($t5 >> 8) & 255); $__hbM[$t4 + 2] = chr(($t5 >> 16) & 255); $__hbM[$t4 + 3] = chr(($t5 >> 24) & 255);
$t6 = $l0 + 16; $t7 = 1; if ($t6 + 1 > $__hbN) __oob($t6);
$__hbM[$t6] = chr($t7 & 255);
$t8 = $l0 + 12; $t9 = $l3; if ($t8 + 4 > $__hbN) __oob($t8);
$__hbM[$t8] = chr($t9 & 255); $__hbM[$t8 + 1] = chr(($t9 >> 8) & 255); $__hbM[$t8 + 2] = chr(($t9 >> 16) & 255); $__hbM[$t8 + 3] = chr(($t9 >> 24) & 255);
$t10 = $l0 + 8; $t11 = 1; if ($t10 + 1 > $__hbN) __oob($t10);
$__hbM[$t10] = chr($t11 & 255);
$t12 = $l0; $t13 = 0; if ($t12 + 8 > $__hbN) __oob($t12);
__st64($__hbM, $t12, $t13);
$__hbG0 = ($l2 + 16) & 0xFFFFFFFF;
}

function f2611($l0, $l1, $l2, $l3, $l4) {
global $__hbM, $__hbN;
global $__hbG0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l5 = ($__hbG0 - 48) & 0xFFFFFFFF;
$__hbG0 = $l5;
do {
do {
do {
$t0 = ($l2 === 0);
if ($t0) { break 1; }
do {
do {
$l2 = ((($l2 << (3 & 31)) & 0xFFFFFFFF) + 4294967288) & 0xFFFFFFFF;
$l12 = __mul64($l4, (($l2 >> (3 & 31))));
$t1 = ((__shru64($l12, 32)) & 0xFFFFFFFF);
if ($t1) { break 1; }
$t2 = $l1 + 4; if ($t2 + 4 > $__hbN) __oob($t2);
$l6 = unpack('V', $__hbM, $t2)[1];
$l7 = ($l6 + (($l12 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t3 = ($l7 < $l6);
if ($t3) { break 1; }
$t4 = $l1; if ($t4 + 4 > $__hbN) __oob($t4);
$l8 = unpack('V', $__hbM, $t4)[1];
$l9 = $l2;
$l1 = ($l1 + 8) & 0xFFFFFFFF;
$l10 = $l1;
while (true) {
$t5 = ($l9 === 0);
if ($t5) { break 3; }
$l9 = ($l9 + 4294967288) & 0xFFFFFFFF;
$t6 = $l10 + 4; if ($t6 + 4 > $__hbN) __oob($t6);
$l11 = unpack('V', $__hbM, $t6)[1];
$l10 = ($l10 + 8) & 0xFFFFFFFF;
$l7 = ($l11 + $l7) & 0xFFFFFFFF;
$t7 = ($l7 >= $l11);
if ($t7) { continue 1; }
break;
}
} while (false);
f2989(1106104, 53, 1106160);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
f2536(($l5 + 8) & 0xFFFFFFFF, $l7, 1, 1);
$t8 = $l5 + 28; $t9 = 0; if ($t8 + 4 > $__hbN) __oob($t8);
$__hbM[$t8] = chr($t9 & 255); $__hbM[$t8 + 1] = chr(($t9 >> 8) & 255); $__hbM[$t8 + 2] = chr(($t9 >> 16) & 255); $__hbM[$t8 + 3] = chr(($t9 >> 24) & 255);
$t10 = $l5 + 8; if ($t10 + 8 > $__hbN) __oob($t10);
$t11 = $l5 + 20; $t12 = unpack('P', $__hbM, $t10)[1]; if ($t11 + 8 > $__hbN) __oob($t11);
__st64($__hbM, $t11, $t12);
f2846(($l5 + 20) & 0xFFFFFFFF, $l8, ($l8 + $l6) & 0xFFFFFFFF);
$t13 = $l5 + 28; if ($t13 + 4 > $__hbN) __oob($t13);
$l9 = unpack('V', $__hbM, $t13)[1];
$l10 = ($l7 - $l9) & 0xFFFFFFFF;
$t14 = $l5 + 24; if ($t14 + 4 > $__hbN) __oob($t14);
$l9 = ((unpack('V', $__hbM, $t14)[1]) + $l9) & 0xFFFFFFFF;
do {
do {
do {
do {
do {
do {
$t15 = $l4;
if ($t15 === 0) { break 1; } elseif ($t15 === 1) { break 2; } elseif ($t15 === 2) { break 3; } elseif ($t15 === 3) { break 4; } elseif ($t15 === 4) { break 5; } else { break 6; }
} while (false);
while (true) {
$t16 = ($l2 === 0);
if ($t16) { break 8; }
$t17 = $l1; if ($t17 + 4 > $__hbN) __oob($t17);
$l4 = unpack('V', $__hbM, $t17)[1];
$t18 = $l1 + 4; if ($t18 + 4 > $__hbN) __oob($t18);
$l11 = unpack('V', $__hbM, $t18)[1];
f2807($l9, 0, $l3, 0, 1106088);
f2658(($l5 + 32) & 0xFFFFFFFF, $l9, $l10, $l11);
$t19 = $l5 + 44; if ($t19 + 4 > $__hbN) __oob($t19);
$l10 = unpack('V', $__hbM, $t19)[1];
$t20 = $l5 + 40; if ($t20 + 4 > $__hbN) __oob($t20);
$l9 = unpack('V', $__hbM, $t20)[1];
$t21 = $l5 + 32; if ($t21 + 4 > $__hbN) __oob($t21);
$t22 = $l5 + 36; if ($t22 + 4 > $__hbN) __oob($t22);
f2807(unpack('V', $__hbM, $t21)[1], unpack('V', $__hbM, $t22)[1], $l4, $l11, 1106088);
$l2 = ($l2 + 4294967288) & 0xFFFFFFFF;
$l1 = ($l1 + 8) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
while (true) {
$t23 = ($l2 === 0);
if ($t23) { break 7; }
$t24 = $l1; if ($t24 + 4 > $__hbN) __oob($t24);
$l4 = unpack('V', $__hbM, $t24)[1];
$t25 = $l1 + 4; if ($t25 + 4 > $__hbN) __oob($t25);
$l11 = unpack('V', $__hbM, $t25)[1];
f2658(($l5 + 32) & 0xFFFFFFFF, $l9, $l10, 1);
$t26 = $l5 + 44; if ($t26 + 4 > $__hbN) __oob($t26);
$l9 = unpack('V', $__hbM, $t26)[1];
$t27 = $l5 + 40; if ($t27 + 4 > $__hbN) __oob($t27);
$l10 = unpack('V', $__hbM, $t27)[1];
$t28 = $l5 + 32; if ($t28 + 4 > $__hbN) __oob($t28);
$t29 = $l5 + 36; if ($t29 + 4 > $__hbN) __oob($t29);
f2807(unpack('V', $__hbM, $t28)[1], unpack('V', $__hbM, $t29)[1], $l3, 1, 1106088);
f2658(($l5 + 32) & 0xFFFFFFFF, $l10, $l9, $l11);
$t30 = $l5 + 44; if ($t30 + 4 > $__hbN) __oob($t30);
$l10 = unpack('V', $__hbM, $t30)[1];
$t31 = $l5 + 40; if ($t31 + 4 > $__hbN) __oob($t31);
$l9 = unpack('V', $__hbM, $t31)[1];
$t32 = $l5 + 32; if ($t32 + 4 > $__hbN) __oob($t32);
$t33 = $l5 + 36; if ($t33 + 4 > $__hbN) __oob($t33);
f2807(unpack('V', $__hbM, $t32)[1], unpack('V', $__hbM, $t33)[1], $l4, $l11, 1106088);
$l2 = ($l2 + 4294967288) & 0xFFFFFFFF;
$l1 = ($l1 + 8) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
while (true) {
$t34 = ($l2 === 0);
if ($t34) { break 6; }
$t35 = $l1; if ($t35 + 4 > $__hbN) __oob($t35);
$l4 = unpack('V', $__hbM, $t35)[1];
$t36 = $l1 + 4; if ($t36 + 4 > $__hbN) __oob($t36);
$l11 = unpack('V', $__hbM, $t36)[1];
f2658(($l5 + 32) & 0xFFFFFFFF, $l9, $l10, 2);
$t37 = $l5 + 44; if ($t37 + 4 > $__hbN) __oob($t37);
$l9 = unpack('V', $__hbM, $t37)[1];
$t38 = $l5 + 40; if ($t38 + 4 > $__hbN) __oob($t38);
$l10 = unpack('V', $__hbM, $t38)[1];
$t39 = $l5 + 32; if ($t39 + 4 > $__hbN) __oob($t39);
$t40 = $l5 + 36; if ($t40 + 4 > $__hbN) __oob($t40);
f2807(unpack('V', $__hbM, $t39)[1], unpack('V', $__hbM, $t40)[1], $l3, 2, 1106088);
f2658(($l5 + 32) & 0xFFFFFFFF, $l10, $l9, $l11);
$t41 = $l5 + 44; if ($t41 + 4 > $__hbN) __oob($t41);
$l10 = unpack('V', $__hbM, $t41)[1];
$t42 = $l5 + 40; if ($t42 + 4 > $__hbN) __oob($t42);
$l9 = unpack('V', $__hbM, $t42)[1];
$t43 = $l5 + 32; if ($t43 + 4 > $__hbN) __oob($t43);
$t44 = $l5 + 36; if ($t44 + 4 > $__hbN) __oob($t44);
f2807(unpack('V', $__hbM, $t43)[1], unpack('V', $__hbM, $t44)[1], $l4, $l11, 1106088);
$l2 = ($l2 + 4294967288) & 0xFFFFFFFF;
$l1 = ($l1 + 8) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
while (true) {
$t45 = ($l2 === 0);
if ($t45) { break 5; }
$t46 = $l1; if ($t46 + 4 > $__hbN) __oob($t46);
$l4 = unpack('V', $__hbM, $t46)[1];
$t47 = $l1 + 4; if ($t47 + 4 > $__hbN) __oob($t47);
$l11 = unpack('V', $__hbM, $t47)[1];
f2658(($l5 + 32) & 0xFFFFFFFF, $l9, $l10, 3);
$t48 = $l5 + 44; if ($t48 + 4 > $__hbN) __oob($t48);
$l9 = unpack('V', $__hbM, $t48)[1];
$t49 = $l5 + 40; if ($t49 + 4 > $__hbN) __oob($t49);
$l10 = unpack('V', $__hbM, $t49)[1];
$t50 = $l5 + 32; if ($t50 + 4 > $__hbN) __oob($t50);
$t51 = $l5 + 36; if ($t51 + 4 > $__hbN) __oob($t51);
f2807(unpack('V', $__hbM, $t50)[1], unpack('V', $__hbM, $t51)[1], $l3, 3, 1106088);
f2658(($l5 + 32) & 0xFFFFFFFF, $l10, $l9, $l11);
$t52 = $l5 + 44; if ($t52 + 4 > $__hbN) __oob($t52);
$l10 = unpack('V', $__hbM, $t52)[1];
$t53 = $l5 + 40; if ($t53 + 4 > $__hbN) __oob($t53);
$l9 = unpack('V', $__hbM, $t53)[1];
$t54 = $l5 + 32; if ($t54 + 4 > $__hbN) __oob($t54);
$t55 = $l5 + 36; if ($t55 + 4 > $__hbN) __oob($t55);
f2807(unpack('V', $__hbM, $t54)[1], unpack('V', $__hbM, $t55)[1], $l4, $l11, 1106088);
$l2 = ($l2 + 4294967288) & 0xFFFFFFFF;
$l1 = ($l1 + 8) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
while (true) {
$t56 = ($l2 === 0);
if ($t56) { break 4; }
$t57 = $l1; if ($t57 + 4 > $__hbN) __oob($t57);
$l4 = unpack('V', $__hbM, $t57)[1];
$t58 = $l1 + 4; if ($t58 + 4 > $__hbN) __oob($t58);
$l11 = unpack('V', $__hbM, $t58)[1];
f2658(($l5 + 32) & 0xFFFFFFFF, $l9, $l10, 4);
$t59 = $l5 + 44; if ($t59 + 4 > $__hbN) __oob($t59);
$l9 = unpack('V', $__hbM, $t59)[1];
$t60 = $l5 + 40; if ($t60 + 4 > $__hbN) __oob($t60);
$l10 = unpack('V', $__hbM, $t60)[1];
$t61 = $l5 + 32; if ($t61 + 4 > $__hbN) __oob($t61);
$t62 = $l5 + 36; if ($t62 + 4 > $__hbN) __oob($t62);
f2807(unpack('V', $__hbM, $t61)[1], unpack('V', $__hbM, $t62)[1], $l3, 4, 1106088);
f2658(($l5 + 32) & 0xFFFFFFFF, $l10, $l9, $l11);
$t63 = $l5 + 44; if ($t63 + 4 > $__hbN) __oob($t63);
$l10 = unpack('V', $__hbM, $t63)[1];
$t64 = $l5 + 40; if ($t64 + 4 > $__hbN) __oob($t64);
$l9 = unpack('V', $__hbM, $t64)[1];
$t65 = $l5 + 32; if ($t65 + 4 > $__hbN) __oob($t65);
$t66 = $l5 + 36; if ($t66 + 4 > $__hbN) __oob($t66);
f2807(unpack('V', $__hbM, $t65)[1], unpack('V', $__hbM, $t66)[1], $l4, $l11, 1106088);
$l2 = ($l2 + 4294967288) & 0xFFFFFFFF;
$l1 = ($l1 + 8) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
while (true) {
$t67 = ($l2 === 0);
if ($t67) { break 3; }
$t68 = $l1; if ($t68 + 4 > $__hbN) __oob($t68);
$l6 = unpack('V', $__hbM, $t68)[1];
$t69 = $l1 + 4; if ($t69 + 4 > $__hbN) __oob($t69);
$l11 = unpack('V', $__hbM, $t69)[1];
f2658(($l5 + 32) & 0xFFFFFFFF, $l9, $l10, $l4);
$t70 = $l5 + 44; if ($t70 + 4 > $__hbN) __oob($t70);
$l9 = unpack('V', $__hbM, $t70)[1];
$t71 = $l5 + 40; if ($t71 + 4 > $__hbN) __oob($t71);
$l10 = unpack('V', $__hbM, $t71)[1];
$t72 = $l5 + 32; if ($t72 + 4 > $__hbN) __oob($t72);
$t73 = $l5 + 36; if ($t73 + 4 > $__hbN) __oob($t73);
f2807(unpack('V', $__hbM, $t72)[1], unpack('V', $__hbM, $t73)[1], $l3, $l4, 1106088);
f2658(($l5 + 32) & 0xFFFFFFFF, $l10, $l9, $l11);
$t74 = $l5 + 44; if ($t74 + 4 > $__hbN) __oob($t74);
$l10 = unpack('V', $__hbM, $t74)[1];
$t75 = $l5 + 40; if ($t75 + 4 > $__hbN) __oob($t75);
$l9 = unpack('V', $__hbM, $t75)[1];
$t76 = $l5 + 32; if ($t76 + 4 > $__hbN) __oob($t76);
$t77 = $l5 + 36; if ($t77 + 4 > $__hbN) __oob($t77);
f2807(unpack('V', $__hbM, $t76)[1], unpack('V', $__hbM, $t77)[1], $l6, $l11, 1106088);
$l2 = ($l2 + 4294967288) & 0xFFFFFFFF;
$l1 = ($l1 + 8) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t78 = $l0 + 8; $t79 = 0; if ($t78 + 4 > $__hbN) __oob($t78);
$__hbM[$t78] = chr($t79 & 255); $__hbM[$t78 + 1] = chr(($t79 >> 8) & 255); $__hbM[$t78 + 2] = chr(($t79 >> 16) & 255); $__hbM[$t78 + 3] = chr(($t79 >> 24) & 255);
$t80 = $l0; $t81 = 4294967296; if ($t80 + 8 > $__hbN) __oob($t80);
__st64($__hbM, $t80, $t81);
break 2;
} while (false);
$t82 = $l5 + 20; if ($t82 + 8 > $__hbN) __oob($t82);
$t83 = $l0; $t84 = unpack('P', $__hbM, $t82)[1]; if ($t83 + 8 > $__hbN) __oob($t83);
__st64($__hbM, $t83, $t84);
$t85 = $l0 + 8; $t86 = ($l7 - $l10) & 0xFFFFFFFF; if ($t85 + 4 > $__hbN) __oob($t85);
$__hbM[$t85] = chr($t86 & 255); $__hbM[$t85 + 1] = chr(($t86 >> 8) & 255); $__hbM[$t85 + 2] = chr(($t86 >> 16) & 255); $__hbM[$t85 + 3] = chr(($t86 >> 24) & 255);
} while (false);
$__hbG0 = ($l5 + 48) & 0xFFFFFFFF;
}

function f2612($l0, $l1, $l2, $l3, $l4) {
global $__hbM, $__hbN;
$t0 = f2838($l1, $l2, $l3, $l4);
$l3 = $t0;
$t1 = $l0 + 4; $t2 = ($l2 - $l4) & 0xFFFFFFFF; if ($t1 + 4 > $__hbN) __oob($t1);
$__hbM[$t1] = chr($t2 & 255); $__hbM[$t1 + 1] = chr(($t2 >> 8) & 255); $__hbM[$t1 + 2] = chr(($t2 >> 16) & 255); $__hbM[$t1 + 3] = chr(($t2 >> 24) & 255);
$t3 = $l0; $t4 = ($l3) ? (($l1 + $l4) & 0xFFFFFFFF) : 0; if ($t3 + 4 > $__hbN) __oob($t3);
$__hbM[$t3] = chr($t4 & 255); $__hbM[$t3 + 1] = chr(($t4 >> 8) & 255); $__hbM[$t3 + 2] = chr(($t4 >> 16) & 255); $__hbM[$t3 + 3] = chr(($t4 >> 24) & 255);
}

function f2613($l0) {
global $__hbM, $__hbN;
global $__hbG0;
$l1 = 0;
$l2 = 0;
$l1 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l1;
$l2 = 4294967295;
do {
$t0 = ($l0 === 4294967295);
if ($t0) { break 1; }
$t1 = $l1 + 12; $t2 = $l0; if ($t1 + 4 > $__hbN) __oob($t1);
$__hbM[$t1] = chr($t2 & 255); $__hbM[$t1 + 1] = chr(($t2 >> 8) & 255); $__hbM[$t1 + 2] = chr(($t2 >> 16) & 255); $__hbM[$t1 + 3] = chr(($t2 >> 24) & 255);
$t3 = f2614(($l1 + 12) & 0xFFFFFFFF);
$l2 = ($t3) ? $l0 : 4294967295;
} while (false);
$__hbG0 = ($l1 + 16) & 0xFFFFFFFF;
return $l2;
}

function f2614($l0) {
global $__hbM, $__hbN;
$t0 = $l0; if ($t0 + 4 > $__hbN) __oob($t0);
$l0 = unpack('V', $__hbM, $t0)[1];
return (($l0 > 96)) ? ((int)(($l0 < 103))) : ((($l0 > 64)) ? ((int)(($l0 < 71))) : ((int)(((($l0 + 4294967248) & 0xFFFFFFFF) < 10))));
}

function f2615($l0, $l1, $l2) {
global $__hbM, $__hbN;
global $__hbG0;
$l3 = 0;
$l4 = 0;
$l3 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l3;
$l4 = 0;
do {
do {
do {
$t0 = ($l1 !== 1);
if ($t0) { break 1; }
$t1 = f2613(((((($l2 ^ 55296) + 4293853184) & 0xFFFFFFFF) < 4293855232)) ? 4294967295 : $l2);
$l1 = $t1;
$t2 = ($l1 !== 4294967295);
if ($t2) { break 2; }
} while (false);
break 2;
} while (false);
f2616(($l3 + 8) & 0xFFFFFFFF, $l1);
$t3 = $l3 + 12; if ($t3 + 4 > $__hbN) __oob($t3);
$l1 = unpack('V', $__hbM, $t3)[1];
$t4 = $l3 + 8; if ($t4 + 4 > $__hbN) __oob($t4);
$l4 = unpack('V', $__hbM, $t4)[1];
} while (false);
$t5 = $l0 + 4; $t6 = $l1; if ($t5 + 4 > $__hbN) __oob($t5);
$__hbM[$t5] = chr($t6 & 255); $__hbM[$t5 + 1] = chr(($t6 >> 8) & 255); $__hbM[$t5 + 2] = chr(($t6 >> 16) & 255); $__hbM[$t5 + 3] = chr(($t6 >> 24) & 255);
$t7 = $l0; $t8 = $l4; if ($t7 + 4 > $__hbN) __oob($t7);
$__hbM[$t7] = chr($t8 & 255); $__hbM[$t7 + 1] = chr(($t8 >> 8) & 255); $__hbM[$t7 + 2] = chr(($t8 >> 16) & 255); $__hbM[$t7 + 3] = chr(($t8 >> 24) & 255);
$__hbG0 = ($l3 + 16) & 0xFFFFFFFF;
}

function f2616($l0, $l1) {
global $__hbM, $__hbN;
$l1 = (($l1 > 57)) ? ((((($l1 + 4294967231) & 0xFFFFFFFF) & 4294967263) + 10) & 0xFFFFFFFF) : (($l1 + 4294967248) & 0xFFFFFFFF);
$t0 = $l0 + 4; $t1 = $l1; if ($t0 + 4 > $__hbN) __oob($t0);
$__hbM[$t0] = chr($t1 & 255); $__hbM[$t0 + 1] = chr(($t1 >> 8) & 255); $__hbM[$t0 + 2] = chr(($t1 >> 16) & 255); $__hbM[$t0 + 3] = chr(($t1 >> 24) & 255);
$t2 = $l0; $t3 = (int)(($l1 < 16)); if ($t2 + 4 > $__hbN) __oob($t2);
$__hbM[$t2] = chr($t3 & 255); $__hbM[$t2 + 1] = chr(($t3 >> 8) & 255); $__hbM[$t2 + 2] = chr(($t3 >> 16) & 255); $__hbM[$t2 + 3] = chr(($t3 >> 24) & 255);
}

